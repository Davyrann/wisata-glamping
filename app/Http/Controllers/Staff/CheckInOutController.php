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

class CheckInOutController extends Controller
{
    /**
     * Menampilkan halaman pencarian reservasi Staff.
     */
    public function index(Request $request): View
    {
        $bookingCode = trim((string) $request->query('booking_code', ''));

        $booking = $bookingCode !== ''
            ? Booking::with('room')
                ->where('booking_code', $bookingCode)
                ->first()
            : null;

        return view('staff.checkin.index', compact('booking', 'bookingCode'));
    }

    /**
     * Memproses check-in mulai pukul 14.00 WIB pada tanggal reservasi.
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

            if ($lockedBooking->check_in_date->toDateString() !== $now->toDateString()) {
                throw ValidationException::withMessages([
                    'booking' => 'Check-in hanya dapat dilakukan pada tanggal check-in yang terdaftar.',
                ]);
            }

            if ($now->format('H:i:s') < '14:00:00') {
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
     * Memproses check-out pada tanggal reservasi paling lambat pukul 12.00 WIB.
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

            if ($lockedBooking->check_out_date->toDateString() !== $now->toDateString()) {
                throw ValidationException::withMessages([
                    'booking' => 'Check-out hanya dapat dilakukan pada tanggal check-out yang terdaftar.',
                ]);
            }

            if ($now->format('H:i:s') > '12:00:00') {
                throw ValidationException::withMessages([
                    'booking' => 'Batas waktu check-out adalah pukul 12.00 WIB.',
                ]);
            }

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
}
