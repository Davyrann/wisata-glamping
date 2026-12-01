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

/**
 * Mengelola persetujuan dan penolakan permohonan pembatalan reservasi oleh Staff.
 */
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
        return $this->reviewRequest(
            $request,
            $cancellationRequest,
            decision: 'approved',
            bookingStatus: 'cancelled',
            logAction: 'staff.cancellation_approved',
            errorMessage: 'Status reservasi tidak sesuai untuk persetujuan pembatalan.',
            successMessage: 'Pengajuan pembatalan berhasil disetujui.'
        );
    }

    /**
     * Menolak pengajuan pembatalan dan mengembalikan booking ke confirmed.
     */
    public function reject(
        Request $request,
        CancellationRequestModel $cancellationRequest
    ): RedirectResponse {
        return $this->reviewRequest(
            $request,
            $cancellationRequest,
            decision: 'rejected',
            bookingStatus: 'confirmed',
            logAction: 'staff.cancellation_rejected',
            errorMessage: 'Status reservasi tidak sesuai untuk penolakan pembatalan.',
            successMessage: 'Pengajuan pembatalan berhasil ditolak.'
        );
    }

    /**
     * Memproses keputusan staf (setujui/tolak) secara atomik beserta catatan administrasi.
     */
    private function reviewRequest(
        Request $request,
        CancellationRequestModel $cancellationRequest,
        string $decision,
        string $bookingStatus,
        string $logAction,
        string $errorMessage,
        string $successMessage
    ): RedirectResponse {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $rawNote = isset($validated['admin_note']) ? trim($validated['admin_note']) : '';
        $adminNote = $rawNote !== '' ? $rawNote : null;

        DB::transaction(function () use (
            $request,
            $cancellationRequest,
            $decision,
            $bookingStatus,
            $logAction,
            $errorMessage,
            $adminNote
        ): void {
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
                    'cancellation' => $errorMessage,
                ]);
            }

            $lockedCancellation->update([
                'status' => $decision,
                'admin_note' => $adminNote,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now('Asia/Jakarta'),
            ]);

            $booking->update([
                'status' => $bookingStatus,
            ]);

            $logDescription = $decision === 'approved'
                ? "Staff menyetujui pembatalan reservasi {$booking->booking_code}. Refund: Rp".number_format((float) $lockedCancellation->refund_amount, 0, ',', '.')
                : "Staff menolak pembatalan reservasi {$booking->booking_code}.";

            if ($adminNote !== null) {
                $logDescription .= " Catatan: {$adminNote}";
            }

            ActivityLog::record(
                $request->user(),
                $logAction,
                $logDescription,
                $request
            );
        });

        return redirect()
            ->route('staff.cancellations.index')
            ->with('success', $successMessage);
    }
}
