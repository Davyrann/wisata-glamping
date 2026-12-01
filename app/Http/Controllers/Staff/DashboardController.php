<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CancellationRequest;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Menampilkan dashboard operasional, metrik pendapatan, dan performa 6 bulan untuk Staff.
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard operasional Staff.
     */
    public function __invoke(Request $request): View
    {
        $today = now('Asia/Jakarta')->toDateString();

        $paidStatuses = [
            'confirmed',
            'cancellation_requested',
            'checked_in',
            'completed',
        ];

        $activeStatuses = [
            'confirmed',
            'cancellation_requested',
            'checked_in',
        ];

        // Kapasitas kamar.
        $totalRooms = Room::count();
        $totalStock = (int) Room::sum('total_stock');

        // Ringkasan operasional.
        $metrics = [
            'today_checkins' => Booking::whereDate('check_in_date', $today)
                ->whereIn('status', ['confirmed', 'checked_in'])
                ->count(),

            'active_reservations' => Booking::whereIn(
                'status',
                $activeStatuses
            )->count(),

            'pending_cancellations' => CancellationRequest::where(
                'status',
                'pending'
            )->count(),

            'total_rooms' => $totalRooms,
            'total_stock' => $totalStock,
        ];

        // Kamar yang sedang digunakan hari ini (menghitung total unit per booking).
        $occupiedUnits = (int) Booking::whereIn('status', $activeStatuses)
            ->whereDate('check_in_date', '<=', $today)
            ->whereDate('check_out_date', '>', $today)
            ->sum('quantity');

        $metrics['occupied_units'] = $occupiedUnits;

        $metrics['occupancy_rate'] = $totalStock > 0
            ? round(($occupiedUnits / $totalStock) * 100, 1)
            : 0;

        // Pendapatan dari booking yang sudah dibayar.
        // Booking yang dibatalkan melalui pengajuan disetujui tetap diperhitungkan.
        $paidBookings = Booking::where(function ($query) use ($paidStatuses) {
            $query->whereIn('status', $paidStatuses)
                ->orWhereHas('cancellationRequests', function ($cancellationQuery) {
                    $cancellationQuery->where('status', 'approved');
                });
        });

        $grossRevenue = (float) (clone $paidBookings)->sum('total_amount');

        $totalRefunds = (float) CancellationRequest::where(
            'status',
            'approved'
        )->sum('refund_amount');

        $metrics['total_revenue'] = max(
            0,
            $grossRevenue - $totalRefunds
        );

        // Pendapatan bersih pada bulan berjalan (konversi ke UTC sesuai penyimpanan created_at/reviewed_at).
        $monthStart = now('Asia/Jakarta')->startOfMonth();
        $nextMonth = $monthStart->copy()->addMonth();
        $monthStartUtc = $monthStart->copy()->utc();
        $nextMonthUtc = $nextMonth->copy()->utc();

        $monthlyGrossRevenue = (float) (clone $paidBookings)
            ->where('created_at', '>=', $monthStartUtc)
            ->where('created_at', '<', $nextMonthUtc)
            ->sum('total_amount');

        $monthlyRefunds = (float) CancellationRequest::where('status', 'approved')
            ->where(function ($query) use ($monthStartUtc, $nextMonthUtc): void {
                $query->where(function ($reviewed) use ($monthStartUtc, $nextMonthUtc): void {
                    $reviewed->whereNotNull('reviewed_at')
                        ->where('reviewed_at', '>=', $monthStartUtc)
                        ->where('reviewed_at', '<', $nextMonthUtc);
                })->orWhere(function ($fallback) use ($monthStartUtc, $nextMonthUtc): void {
                    $fallback->whereNull('reviewed_at')
                        ->where('created_at', '>=', $monthStartUtc)
                        ->where('created_at', '<', $nextMonthUtc);
                });
            })
            ->sum('refund_amount');

        $metrics['monthly_revenue'] = max(
            0,
            $monthlyGrossRevenue - $monthlyRefunds
        );

        // Data grafik enam bulan terakhir.
        $performance = collect(range(5, 0))->map(
            function (int $monthsAgo) use ($paidStatuses, $totalStock): array {
                $period = now('Asia/Jakarta')
                    ->startOfMonth()
                    ->subMonths($monthsAgo);

                $periodEnd = $period->copy()->addMonth();
                $periodUtc = $period->copy()->utc();
                $periodEndUtc = $periodEnd->copy()->utc();

                $startDate = $period->toDateString();
                $endDate = $periodEnd->toDateString();

                // Jumlah reservasi yang mulai menginap pada periode tersebut.
                $rentalCount = Booking::whereIn('status', $paidStatuses)
                    ->whereDate('check_in_date', '>=', $startDate)
                    ->whereDate('check_in_date', '<', $endDate)
                    ->count();

                // Rasio pembatalan terhadap seluruh booking yang dibuat.
                $totalBookings = Booking::where('created_at', '>=', $periodUtc)
                    ->where('created_at', '<', $periodEndUtc)
                    ->count();

                $cancelledBookings = Booking::where('status', 'cancelled')
                    ->where('created_at', '>=', $periodUtc)
                    ->where('created_at', '<', $periodEndUtc)
                    ->count();

                $cancellationRate = $totalBookings > 0
                    ? round(
                        ($cancelledBookings / $totalBookings) * 100,
                        1
                    )
                    : 0;

                // Mengambil booking yang rentang menginapnya bersinggungan
                // dengan bulan yang sedang dihitung.
                $overlappingBookings = Booking::whereIn('status', $paidStatuses)
                    ->whereDate('check_in_date', '<', $endDate)
                    ->whereDate('check_out_date', '>', $startDate)
                    ->get(['check_in_date', 'check_out_date', 'quantity']);

                // Hitung unit-malam terpakai dengan menyamakan timezone batas bulan ke cast date model.
                $bookedNights = 0;

                foreach ($overlappingBookings as $booking) {
                    $checkIn = $booking->check_in_date->copy()->startOfDay();
                    $checkOut = $booking->check_out_date->copy()->startOfDay();
                    $dateTimezone = $checkIn->getTimezone();

                    $monthDateStart = Carbon::parse($startDate, $dateTimezone)->startOfDay();
                    $monthDateEnd = Carbon::parse($endDate, $dateTimezone)->startOfDay();

                    $overlapStart = $checkIn->greaterThan($monthDateStart)
                        ? $checkIn
                        : $monthDateStart;

                    $overlapEnd = $checkOut->lessThan($monthDateEnd)
                        ? $checkOut
                        : $monthDateEnd;

                    if ($overlapEnd->greaterThan($overlapStart)) {
                        $bookedNights += (int) round($overlapStart->diffInDays($overlapEnd)) * max(1, (int) $booking->quantity);
                    }
                }

                $availableNights = $totalStock * $period->daysInMonth;

                $occupancyRate = $availableNights > 0
                    ? round(
                        ($bookedNights / $availableNights) * 100,
                        1
                    )
                    : 0;

                return [
                    'label' => $period->copy()->locale('id')->translatedFormat('M Y'),
                    'rentals' => $rentalCount,
                    'cancellation_rate' => $cancellationRate,
                    'occupancy_rate' => $occupancyRate,
                ];
            }
        );

        // Reservasi terbaru beserta informasi kamar.
        $recentBookings = Booking::with('room')
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('staff.dashboard', [
            'user' => $request->user(),
            'metrics' => $metrics,
            'performance' => $performance,
            'recentBookings' => $recentBookings,
        ]);
    }
}
