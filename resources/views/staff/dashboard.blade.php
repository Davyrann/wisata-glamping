@extends('layouts.dashboard', [
    'title' => 'Dashboard Operasional Staf',
    'subtitle' => 'Panel Staf Glamping / Operasional'
])

@section('content')
@php
    $maxRentals = max(1, (int) $performance->max('rentals'));
    $statusLabels = [
        'unpaid' => 'Belum Dibayar',
        'confirmed' => 'Dikonfirmasi',
        'cancellation_requested' => 'Menunggu Pembatalan',
        'checked_in' => 'Sedang Menginap',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
@endphp

<div class="mb-8">
    <div class="flex items-center gap-2 mb-2">
        <p class="text-xs tracking-[0.14em] uppercase text-text-muted">Operasional Staf</p>
        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-sunken text-text-muted">
            Role: {{ auth()->user()->role }}
        </span>
    </div>

    <h1 class="font-display text-[clamp(1.8rem,3vw,2.5rem)] font-semibold leading-tight">
        Dashboard Operasional
    </h1>

    <p class="mt-2 text-text-muted text-sm sm:text-base">
        Pantau aktivitas reservasi, pendapatan, penggunaan kamar, dan operasional glamping.
    </p>
</div>

{{-- Metrik utama --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="bg-surface border border-line rounded-[10px] p-5">
        <p class="text-xs text-text-muted font-medium mb-2">CHECK-IN HARI INI</p>
        <p class="font-display text-2xl font-semibold tabular-nums">
            {{ number_format($metrics['today_checkins']) }}
        </p>
        <p class="text-xs text-text-muted mt-1">Jadwal kedatangan tamu</p>
    </div>

    <div class="bg-surface border border-line rounded-[10px] p-5">
        <p class="text-xs text-text-muted font-medium mb-2">RESERVASI AKTIF</p>
        <p class="font-display text-2xl font-semibold tabular-nums">
            {{ number_format($metrics['active_reservations']) }}
        </p>
        <p class="text-xs text-text-muted mt-1">Reservasi berjalan</p>
    </div>

    <div class="bg-surface border border-line rounded-[10px] p-5">
        <p class="text-xs text-text-muted font-medium mb-2">PEMBATALAN PENDING</p>
        <p class="font-display text-2xl font-semibold tabular-nums {{ $metrics['pending_cancellations'] > 0 ? 'text-unpaid-fg' : '' }}">
            {{ number_format($metrics['pending_cancellations']) }}
        </p>
        <p class="text-xs text-text-muted mt-1">Menunggu keputusan staf</p>
    </div>

    <div class="bg-surface border border-line rounded-[10px] p-5">
        <p class="text-xs text-text-muted font-medium mb-2">TOTAL TIPE KAMAR</p>
        <p class="font-display text-2xl font-semibold tabular-nums">
            {{ number_format($metrics['total_rooms']) }}
        </p>
        <p class="text-xs text-text-muted mt-1">Jenis kamar tersedia di sistem</p>
    </div>
</div>

{{-- Ringkasan pendapatan --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
    <div class="bg-surface border border-line rounded-[10px] p-5 sm:p-6">
        <p class="text-xs text-text-muted font-medium mb-2">TOTAL PENDAPATAN BERSIH</p>
        <p class="font-display text-2xl sm:text-3xl font-semibold tabular-nums">
            Rp {{ number_format($metrics['total_revenue'], 0, ',', '.') }}
        </p>
        <p class="text-xs text-text-muted mt-2">
            Pendapatan setelah dikurangi refund yang disetujui
        </p>
    </div>

    <div class="bg-surface border border-line rounded-[10px] p-5 sm:p-6">
        <p class="text-xs text-text-muted font-medium mb-2">PENDAPATAN BULAN INI</p>
        <p class="font-display text-2xl sm:text-3xl font-semibold tabular-nums">
            Rp {{ number_format($metrics['monthly_revenue'], 0, ',', '.') }}
        </p>
        <p class="text-xs text-text-muted mt-2">
            Perhitungan pendapatan bersih pada bulan berjalan
        </p>
    </div>
</div>

{{-- Pemakaian unit saat ini --}}
<section class="bg-surface border border-line rounded-[10px] p-5 sm:p-6 mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h2 class="font-semibold text-lg">Pemakaian Unit Kamar</h2>
            <p class="text-xs text-text-muted mt-1">
                Persentase unit yang sedang dipesan untuk hari ini
            </p>
        </div>

        <p class="font-display text-2xl font-semibold tabular-nums">
            {{ number_format($metrics['occupancy_rate'], 1, ',', '.') }}%
        </p>
    </div>

    <div class="w-full h-3 rounded-full bg-sunken overflow-hidden">
        <div
            class="h-full rounded-full bg-pine-700"
            style="width: {{ min(100, max(0, $metrics['occupancy_rate'])) }}%"
        ></div>
    </div>

    <p class="text-xs text-text-muted mt-3">
        Data dihitung berdasarkan reservasi aktif yang tanggal menginapnya mencakup hari ini.
    </p>
</section>

{{-- Grafik tren penyewaan --}}
<section class="bg-surface border border-line rounded-[10px] p-5 sm:p-7 mb-8">
    <div class="mb-6">
        <h2 class="font-semibold text-lg">Tren Penyewaan</h2>
        <p class="text-xs text-text-muted mt-1">
            Jumlah reservasi berdasarkan tanggal check-in selama enam bulan terakhir
        </p>
    </div>

    <div class="space-y-5">
        @foreach ($performance as $period)
            <div>
                <div class="flex items-center justify-between gap-3 mb-2 text-xs">
                    <span class="font-medium">{{ $period['label'] }}</span>
                    <span class="text-text-muted tabular-nums">
                        {{ $period['rentals'] }} reservasi
                    </span>
                </div>

                <div class="w-full h-3 rounded-full bg-sunken overflow-hidden">
                    <div
                        class="h-full rounded-full bg-pine-700"
                        style="width: {{ min(100, ($period['rentals'] / $maxRentals) * 100) }}%"
                    ></div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Rasio pembatalan dan okupansi per bulan --}}
<section class="bg-surface border border-line rounded-[10px] p-5 sm:p-7 mb-8">
    <div class="mb-6">
        <h2 class="font-semibold text-lg">Evaluasi Operasional Bulanan</h2>
        <p class="text-xs text-text-muted mt-1">
            Perbandingan rasio pembatalan dan pemakaian unit kamar
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-line text-text-muted uppercase text-[11px]">
                    <th class="py-3 px-3">Bulan</th>
                    <th class="py-3 px-3">Rasio Pembatalan</th>
                    <th class="py-3 px-3">Okupansi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-line">
                @foreach ($performance as $period)
                    <tr>
                        <td class="py-3 px-3 font-medium">{{ $period['label'] }}</td>
                        <td class="py-3 px-3 tabular-nums">
                            {{ number_format($period['cancellation_rate'], 1, ',', '.') }}%
                        </td>
                        <td class="py-3 px-3 tabular-nums">
                            {{ number_format($period['occupancy_rate'], 1, ',', '.') }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

{{-- Transaksi terbaru --}}
<section class="bg-surface border border-line rounded-[10px] p-5 sm:p-7">
    <div class="mb-5">
        <h2 class="font-semibold text-lg">Aktivitas Reservasi Terkini</h2>
        <p class="text-xs text-text-muted mt-1">
            Lima pemesanan terbaru yang tercatat di sistem
        </p>
    </div>

    @if ($recentBookings->isEmpty())
        <div class="py-8 text-center text-xs text-text-muted">
            Belum ada data reservasi tercatat di sistem.
        </div>
    @else
        <div class="md:hidden space-y-3">
            @foreach ($recentBookings as $booking)
                <article class="border border-line rounded-[10px] p-4 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-semibold">{{ $booking->booking_code }}</span>
                        <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-sunken">
                            {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                        </span>
                    </div>
                    <p class="text-sm font-semibold">{{ $booking->guest_name }}</p>
                    <p class="text-xs text-text-muted">{{ $booking->room_name }} · Check-in {{ $booking->check_in_date->format('d-m-Y') }}</p>
                    <p class="text-sm font-semibold tabular-nums text-pine-700">Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}</p>
                </article>
            @endforeach
        </div>

        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-line text-text-muted uppercase text-[11px]">
                        <th class="py-3 px-3">Kode Booking</th>
                        <th class="py-3 px-3">Tamu</th>
                        <th class="py-3 px-3">Kamar</th>
                        <th class="py-3 px-3">Check-in</th>
                        <th class="py-3 px-3">Total</th>
                        <th class="py-3 px-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-line">
                    @foreach ($recentBookings as $booking)
                        <tr>
                            <td class="py-3 px-3 font-mono font-semibold">
                                {{ $booking->booking_code }}
                            </td>

                            <td class="py-3 px-3 font-medium">
                                {{ $booking->guest_name }}
                            </td>

                            <td class="py-3 px-3">
                                {{ $booking->room_name }}
                            </td>

                            <td class="py-3 px-3 tabular-nums">
                                {{ $booking->check_in_date->format('d-m-Y') }}
                            </td>

                            <td class="py-3 px-3 tabular-nums whitespace-nowrap">
                                Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                            </td>

                            <td class="py-3 px-3">
                                <span class="inline-block px-2 py-1 rounded-full text-[11px] font-semibold bg-sunken">
                                    {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
