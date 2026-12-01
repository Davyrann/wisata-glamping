<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

/**
 * Mengelola inventori tipe/paket kamar glamping oleh Staff.
 */
class RoomController extends Controller
{
    /**
     * Menampilkan daftar inventori kamar.
     */
    public function index(): View
    {
        $rooms = Room::query()
            ->orderBy('name')
            ->paginate(10);

        return view('staff.rooms.index', compact('rooms'));
    }

    /**
     * Menampilkan formulir tambah kamar.
     */
    public function create(): View
    {
        return view('staff.rooms.create');
    }

    /**
     * Menyimpan kamar baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'total_stock' => ['required', 'integer', 'min:0'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $image = $validated['image'] ?? null;
        unset($validated['image']);

        $imagePath = $image?->store('rooms', 'public');

        try {
            DB::transaction(function () use ($validated, $imagePath, $request): void {
                $room = Room::create([
                    ...$validated,
                    'image_path' => $imagePath,
                ]);

                ActivityLog::record(
                    $request->user(),
                    'staff.room_created',
                    "Staff menambahkan kamar {$room->name}.",
                    $request
                );
            });
        } catch (Throwable $exception) {
            if ($imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('staff.rooms.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit kamar.
     */
    public function edit(Room $room): View
    {
        return view('staff.rooms.edit', compact('room'));
    }

    /**
     * Memperbarui data kamar.
     */
    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'total_stock' => ['required', 'integer', 'min:0'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $image = $validated['image'] ?? null;
        unset($validated['image']);

        $newImagePath = $image?->store('rooms', 'public');
        $oldImagePath = null;

        try {
            DB::transaction(function () use (
                $room,
                $validated,
                $newImagePath,
                $request,
                &$oldImagePath
            ): void {
                $lockedRoom = Room::query()
                    ->lockForUpdate()
                    ->findOrFail($room->id);

                $maximumOccupancy = $this->getMaximumConcurrentBookings(
                    $lockedRoom->id
                );

                if ((int) $validated['total_stock'] < $maximumOccupancy) {
                    throw ValidationException::withMessages([
                        'total_stock' => "Stok tidak boleh kurang dari {$maximumOccupancy} karena masih terdapat booking aktif pada periode yang bersamaan.",
                    ]);
                }

                $oldImagePath = $lockedRoom->image_path;

                $lockedRoom->update([
                    ...$validated,
                    'image_path' => $newImagePath ?? $oldImagePath,
                ]);

                ActivityLog::record(
                    $request->user(),
                    'staff.room_updated',
                    "Staff memperbarui data kamar {$lockedRoom->name}.",
                    $request
                );
            });
        } catch (Throwable $exception) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        if ($newImagePath !== null && $oldImagePath !== null && str_starts_with($oldImagePath, 'rooms/')) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('staff.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    /**
     * Menghapus kamar jika belum memiliki riwayat booking.
     */
    public function destroy(Request $request, Room $room): RedirectResponse
    {
        $imagePath = null;

        $deleted = DB::transaction(function () use (
            $room,
            $request,
            &$imagePath
        ): bool {
            $lockedRoom = Room::query()
                ->lockForUpdate()
                ->findOrFail($room->id);

            $hasBookingHistory = Booking::query()
                ->where('room_id', $lockedRoom->id)
                ->exists();

            if ($hasBookingHistory) {
                return false;
            }

            $imagePath = $lockedRoom->image_path;
            $roomName = $lockedRoom->name;

            $lockedRoom->delete();

            ActivityLog::record(
                $request->user(),
                'staff.room_deleted',
                "Staff menghapus kamar {$roomName}.",
                $request
            );

            return true;
        });

        if (! $deleted) {
            return redirect()
                ->route('staff.rooms.index')
                ->with('error', 'Kamar tidak dapat dihapus karena sudah memiliki riwayat booking. Ubah stok menjadi 0 untuk menonaktifkannya.');
        }

        if ($imagePath !== null && str_starts_with($imagePath, 'rooms/')) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('staff.rooms.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }

    /**
     * Menghitung jumlah maksimum booking aktif pada waktu bersamaan.
     *
     * @return int Jumlah kamar minimum yang harus tersedia.
     */
    private function getMaximumConcurrentBookings(int $roomId): int
    {
        $bookings = Booking::query()
            ->where('room_id', $roomId)
            ->whereIn('status', [
                'unpaid',
                'confirmed',
                'cancellation_requested',
                'checked_in',
            ])
            ->get([
                'check_in_date',
                'check_out_date',
                'quantity',
            ]);

        $events = [];

        foreach ($bookings as $booking) {
            $checkIn = strtotime((string) $booking->check_in_date);
            $checkOut = strtotime((string) $booking->check_out_date);
            $units = max(1, (int) $booking->quantity);

            if ($checkIn === false || $checkOut === false) {
                continue;
            }

            $events[] = [
                'date' => $checkIn,
                'change' => $units,
            ];

            $events[] = [
                'date' => $checkOut,
                'change' => -$units,
            ];
        }

        usort($events, static function (array $a, array $b): int {
            return ($a['date'] <=> $b['date'])
                ?: ($a['change'] <=> $b['change']);
        });

        $currentOccupancy = 0;
        $maximumOccupancy = 0;

        foreach ($events as $event) {
            $currentOccupancy += $event['change'];

            $maximumOccupancy = max(
                $maximumOccupancy,
                $currentOccupancy
            );
        }

        return $maximumOccupancy;
    }
}
