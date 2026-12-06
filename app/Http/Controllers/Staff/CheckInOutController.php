<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Mengelola verifikasi kedatangan tamu (check-in) dan serah terima kamar (check-out) oleh Staff.
 */
class CheckInOutController extends Controller
{
    /**
     * Menampilkan halaman pencarian reservasi Staff.
     */
    public function index(Request $request): View
    {
        $bookingCode = strtoupper(trim((string) $request->query('booking_code', '')));

        $booking = $bookingCode !== ''
            ? Booking::with('room')
                ->where('booking_code', $bookingCode)
                ->first()
            : null;

        $bookings = Booking::with('room')
            ->orderByRaw("CASE status WHEN 'checked_in' THEN 1 WHEN 'confirmed' THEN 2 ELSE 3 END")
            ->orderBy('check_in_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('staff.checkin.index', compact('booking', 'bookingCode', 'bookings'));
    }

    /**
     * Memproses check-in mulai pukul 14.00 WIB pada tanggal reservasi hingga sebelum tanggal check-out.
     */
    public function checkIn(Request $request, Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($booking, $request): void {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->status !== 'confirmed') {
                throw ValidationException::withMessages([
                    'booking' => 'Check-in hanya dapat dilakukan pada reservasi berstatus confirmed.',
                ]);
            }

            $now = now('Asia/Jakarta');
            $today = $now->toDateString();
            $checkInDate = $lockedBooking->check_in_date->toDateString();
            $checkOutDate = $lockedBooking->check_out_date->toDateString();

            if ($today < $checkInDate) {
                throw ValidationException::withMessages([
                    'booking' => 'Check-in hanya dapat dilakukan mulai tanggal check-in yang terdaftar.',
                ]);
            }

            if ($today >= $checkOutDate) {
                throw ValidationException::withMessages([
                    'booking' => 'Periode menginap reservasi ini sudah berakhir.',
                ]);
            }

            if ($today === $checkInDate && $now->format('H:i:s') < '14:00:00') {
                throw ValidationException::withMessages([
                    'booking' => 'Check-in baru dapat dilakukan mulai pukul 14.00 WIB.',
                ]);
            }

            $lockedBooking->update([
                'status' => 'checked_in',
                'check_in_at' => $now,
            ]);

            ActivityLog::record(
                $request->user(),
                'staff.check_in',
                "Staff melakukan check-in reservasi {$lockedBooking->booking_code}.",
                $request
            );
        });

        return back()->with('success', 'Check-in berhasil diproses.');
    }

    /**
     * Memproses demo check-in instan tanpa batas tanggal/jam 14.00 WIB untuk keperluan presentasi.
     */
    public function demoCheckIn(Request $request, Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($booking, $request): void {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->status !== 'confirmed') {
                throw ValidationException::withMessages([
                    'booking' => 'Demo check-in instan hanya dapat dilakukan pada reservasi berstatus confirmed.',
                ]);
            }

            $lockedBooking->update([
                'status' => 'checked_in',
                'check_in_at' => now('Asia/Jakarta'),
            ]);

            ActivityLog::record(
                $request->user(),
                'staff.demo_check_in',
                "Staff melakukan demo check-in instan reservasi {$lockedBooking->booking_code}.",
                $request
            );
        });

        return back()->with('success', 'Demo check-in instan berhasil diproses.');
    }

    /**
     * Memproses check-out dan menyimpan checklist serah terima kamar.
     */
    public function checkOut(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'handover_checklist' => ['required', 'array'],
            'handover_checklist.room_clean' => ['required', 'accepted'],
            'handover_checklist.facilities_complete' => ['required', 'accepted'],
            'handover_checklist.key_received' => ['required', 'accepted'],
        ], [
            'handover_checklist.required' => 'Checklist serah terima wajib diisi.',
            'handover_checklist.room_clean.accepted' => 'Pastikan kondisi kamar bersih sudah diperiksa.',
            'handover_checklist.facilities_complete.accepted' => 'Pastikan fasilitas kamar sudah lengkap.',
            'handover_checklist.key_received.accepted' => 'Pastikan kunci kamar sudah diterima.',
        ]);

        DB::transaction(function () use ($booking, $request): void {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->status !== 'checked_in') {
                throw ValidationException::withMessages([
                    'booking' => 'Check-out hanya dapat dilakukan pada reservasi berstatus checked_in.',
                ]);
            }

            $now = now('Asia/Jakarta');

            $lockedBooking->update([
                'status' => 'completed',
                'check_out_at' => $now,
                'handover_checklist' => [
                    'room_clean' => true,
                    'facilities_complete' => true,
                    'key_received' => true,
                ],
            ]);

            ActivityLog::record(
                $request->user(),
                'staff.check_out',
                "Staff melakukan check-out reservasi {$lockedBooking->booking_code}.",
                $request
            );
        });

        return back()->with('success', 'Check-out berhasil. Semua checklist telah tersimpan.');
    }

    /**
     * Memproses demo check-out instan dengan otomatis melengkapi seluruh checklist serah terima.
     */
    public function demoCheckOut(Request $request, Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($booking, $request): void {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->status !== 'checked_in') {
                throw ValidationException::withMessages([
                    'booking' => 'Demo check-out instan hanya dapat dilakukan pada reservasi berstatus checked_in.',
                ]);
            }

            $lockedBooking->update([
                'status' => 'completed',
                'check_out_at' => now('Asia/Jakarta'),
                'handover_checklist' => [
                    'room_clean' => true,
                    'facilities_complete' => true,
                    'key_received' => true,
                ],
            ]);

            ActivityLog::record(
                $request->user(),
                'staff.demo_check_out',
                "Staff melakukan demo check-out instan reservasi {$lockedBooking->booking_code}.",
                $request
            );
        });

        return back()->with('success', 'Demo check-out instan berhasil. Semua checklist otomatis tersimpan.');
    }
}
