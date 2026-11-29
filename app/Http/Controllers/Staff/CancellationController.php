<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\CancellationRequest as CancellationRequestModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CancellationController extends Controller
{
    /**
     * Menampilkan daftar pengajuan pembatalan reservasi.
     */
    public function index(): View
    {
        $cancellations = CancellationRequestModel::with([
            'booking.room',
            'user',
            'reviewer',
        ])
            ->latest()
            ->paginate(10);

        return view('staff.cancellations.index', compact('cancellations'));
    }

    /**
     * Menyetujui pengajuan pembatalan dan mengubah booking menjadi cancelled.
     */
    public function approve(
        Request $request,
        CancellationRequestModel $cancellationRequest
    ): RedirectResponse {
        DB::transaction(function () use ($request, $cancellationRequest): void {
            $lockedCancellation = CancellationRequestModel::query()
                ->whereKey($cancellationRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedCancellation->status !== 'pending') {
                throw ValidationException::withMessages([
                    'cancellation' => 'Pengajuan ini sudah pernah diproses.',
                ]);
            }

            $booking = Booking::query()
                ->whereKey($lockedCancellation->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->status !== 'cancellation_requested') {
                throw ValidationException::withMessages([
                    'cancellation' => 'Status reservasi tidak sesuai untuk persetujuan pembatalan.',
                ]);
            }

            $lockedCancellation->update([
                'status' => 'approved',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now('Asia/Jakarta'),
            ]);

            $booking->update([
                'status' => 'cancelled',
            ]);

            ActivityLog::record(
                $request->user(),
                'staff.cancellation_approved',
                "Staff menyetujui pembatalan reservasi {$booking->booking_code}. Refund: Rp".number_format((float) $lockedCancellation->refund_amount, 0, ',', '.'),
                $request
            );
        });

        return redirect()
            ->route('staff.cancellations.index')
            ->with('success', 'Pengajuan pembatalan berhasil disetujui.');
    }

    /**
     * Menolak pengajuan pembatalan dan mengembalikan booking ke confirmed.
     */
    public function reject(
        Request $request,
        CancellationRequestModel $cancellationRequest
    ): RedirectResponse {
        DB::transaction(function () use ($request, $cancellationRequest): void {
            $lockedCancellation = CancellationRequestModel::query()
                ->whereKey($cancellationRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedCancellation->status !== 'pending') {
                throw ValidationException::withMessages([
                    'cancellation' => 'Pengajuan ini sudah pernah diproses.',
                ]);
            }

            $booking = Booking::query()
                ->whereKey($lockedCancellation->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->status !== 'cancellation_requested') {
                throw ValidationException::withMessages([
                    'cancellation' => 'Status reservasi tidak sesuai untuk penolakan pembatalan.',
                ]);
            }

            $lockedCancellation->update([
                'status' => 'rejected',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now('Asia/Jakarta'),
            ]);

            $booking->update([
                'status' => 'confirmed',
            ]);

            ActivityLog::record(
                $request->user(),
                'staff.cancellation_rejected',
                "Staff menolak pembatalan reservasi {$booking->booking_code}.",
                $request
            );
        });

        return redirect()
            ->route('staff.cancellations.index')
            ->with('success', 'Pengajuan pembatalan berhasil ditolak.');
    }
}
