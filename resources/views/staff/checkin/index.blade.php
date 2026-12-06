@extends('layouts.dashboard', [
    'title' => 'Check-in & Check-out',
    'subtitle' => 'Panel Staff Glamping / Serah Terima Kamar'
])

@section('content')
<div class="mb-8">
    <p class="text-xs tracking-[0.14em] uppercase text-text-muted mb-2">
        Operasional Staff
    </p>

    <h1 class="font-display text-3xl font-semibold">
        Check-in & Check-out
    </h1>

    <p class="mt-2 text-sm text-text-muted">
        Cari reservasi berdasarkan kode booking untuk melakukan verifikasi kedatangan dan serah terima kamar.
    </p>
</div>

{{-- Form pencarian --}}
<section class="bg-surface border border-line rounded-[10px] p-5 sm:p-7 mb-6">
    <h2 class="font-semibold text-lg mb-1">Cari Reservasi</h2>
    <p class="text-xs text-text-muted mb-5">
        Masukkan kode booking milik tamu.
    </p>

    <form action="{{ route('staff.checkin.index') }}" method="GET"
          class="flex flex-col sm:flex-row gap-3">
        <input
            type="text"
            name="booking_code"
            value="{{ $bookingCode }}"
            placeholder="Contoh: GLAMP-ABCD12"
            required
            class="flex-1 min-h-11 rounded-md border border-line-strong bg-paper px-4 text-sm focus:outline-none focus:ring-2 focus:ring-pine-700"
        >

        <button
            type="submit"
            class="min-h-11 rounded-md bg-pine-700 hover:bg-pine-600 text-white px-6 text-sm font-semibold">
            Cari Booking
        </button>
    </form>
</section>

{{-- Hasil pencarian --}}
@if ($bookingCode !== '')
    @if ($booking)
        <section class="bg-surface border border-line rounded-[10px] p-5 sm:p-7">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-6">
                <div>
                    <p class="text-xs text-text-muted uppercase tracking-wider mb-1">
                        Informasi Reservasi
                    </p>
                    <h2 class="font-semibold text-xl font-mono">
                        {{ $booking->booking_code }}
                    </h2>
                </div>

                <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold bg-sunken">
                    {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm mb-7">
                <div>
                    <p class="text-xs text-text-muted mb-1">Nama Tamu</p>
                    <p class="font-semibold">{{ $booking->guest_name }}</p>
                </div>

                <div>
                    <p class="text-xs text-text-muted mb-1">Nomor Telepon</p>
                    <p class="font-semibold">{{ $booking->guest_phone }}</p>
                </div>

                <div>
                    <p class="text-xs text-text-muted mb-1">Kamar</p>
                    <p class="font-semibold">{{ $booking->room?->name ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-xs text-text-muted mb-1">Kategori Kamar</p>
                    <p class="font-semibold">{{ $booking->room?->category ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-xs text-text-muted mb-1">Tanggal Check-in</p>
                    <p class="font-semibold">
                        {{ $booking->check_in_date->format('d-m-Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-text-muted mb-1">Tanggal Check-out</p>
                    <p class="font-semibold">
                        {{ $booking->check_out_date->format('d-m-Y') }}
                    </p>
                </div>

                @if ($booking->check_in_at)
                    <div>
                        <p class="text-xs text-text-muted mb-1">Waktu Check-in</p>
                        <p class="font-semibold">
                            {{ $booking->check_in_at->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB
                        </p>
                    </div>
                @endif

                @if ($booking->check_out_at)
                    <div>
                        <p class="text-xs text-text-muted mb-1">Waktu Check-out</p>
                        <p class="font-semibold">
                            {{ $booking->check_out_at->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB
                        </p>
                    </div>
                @endif
            </div>

            <div class="border-t border-line pt-6">
                @if ($booking->status === 'confirmed')
                    <h3 class="font-semibold text-lg mb-2">Verifikasi Check-in</h3>

                    <p class="text-sm text-text-muted mb-5">
                        Pastikan identitas dan reservasi tamu sudah sesuai sebelum memproses check-in. Check-in reguler mengikuti jadwal mulai pukul 14.00 WIB, sedangkan mode demo dapat langsung memproses kapan saja.
                    </p>

                    <div class="flex flex-col sm:flex-row flex-wrap gap-3">
                        <form
                            method="POST"
                            action="{{ route('staff.checkin.process', $booking) }}"
                            data-confirm="Apakah Anda yakin ingin memproses check-in tamu ini?"
                            data-confirm-title="Konfirmasi Check-in"
                            data-confirm-label="Proses Check-in">
                            @csrf

                            <button
                                type="submit"
                                class="w-full sm:w-auto min-h-11 rounded-md bg-pine-700 hover:bg-pine-600 text-white px-6 text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pine-700">
                                Proses Check-in
                            </button>
                        </form>

                        <form
                            method="POST"
                            action="{{ route('staff.checkin.demo', $booking) }}"
                            data-confirm="Jalankan demo check-in instan tanpa menunggu tanggal dan pukul 14.00 WIB?"
                            data-confirm-title="Demo Check-in Instan"
                            data-confirm-label="Ya, Check-in Instan">
                            @csrf

                            <button
                                type="submit"
                                class="w-full sm:w-auto min-h-11 rounded-md border border-ember-600/40 bg-ember-100 hover:bg-ember-100/80 text-text px-6 text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ember-600">
                                Demo Check-in Instan
                            </button>
                        </form>
                    </div>

                @elseif ($booking->status === 'checked_in')
                    <h3 class="font-semibold text-lg mb-2">Checklist Serah Terima Kamar</h3>

                    <p class="text-sm text-text-muted mb-5">
                        Pastikan ketiga kondisi berikut sudah diperiksa sebelum menyelesaikan check-out.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('staff.checkout.process', $booking) }}"
                        data-confirm="Pastikan semua checklist telah diperiksa. Lanjutkan check-out?"
                        data-confirm-title="Konfirmasi Check-out"
                        data-confirm-label="Proses Check-out">
                        @csrf

                        <div class="space-y-4 mb-6">
                            <label class="flex items-start gap-3 p-4 border border-line rounded-md cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="handover_checklist[room_clean]"
                                    value="1"
                                    required
                                    class="mt-1 h-4 w-4 accent-green-700"
                                >
                                <span>
                                    <span class="block text-sm font-semibold">Kamar Bersih</span>
                                    <span class="block text-xs text-text-muted mt-1">
                                        Kondisi kamar sudah diperiksa dan bersih.
                                    </span>
                                </span>
                            </label>

                            <label class="flex items-start gap-3 p-4 border border-line rounded-md cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="handover_checklist[facilities_complete]"
                                    value="1"
                                    required
                                    class="mt-1 h-4 w-4 accent-green-700"
                                >
                                <span>
                                    <span class="block text-sm font-semibold">Fasilitas Lengkap</span>
                                    <span class="block text-xs text-text-muted mt-1">
                                        Seluruh fasilitas kamar sudah diperiksa.
                                    </span>
                                </span>
                            </label>

                            <label class="flex items-start gap-3 p-4 border border-line rounded-md cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="handover_checklist[key_received]"
                                    value="1"
                                    required
                                    class="mt-1 h-4 w-4 accent-green-700"
                                >
                                <span>
                                    <span class="block text-sm font-semibold">Kunci Diterima</span>
                                    <span class="block text-xs text-text-muted mt-1">
                                        Kunci kamar sudah dikembalikan oleh tamu.
                                    </span>
                                </span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="w-full sm:w-auto min-h-11 rounded-md bg-pine-700 hover:bg-pine-600 text-white px-6 text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pine-700">
                            Selesaikan Check-out
                        </button>
                    </form>

                    <div class="mt-5 pt-5 border-t border-line flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <p class="text-xs text-text-muted">
                            Untuk simulasi presentasi cepat, tombol demo langsung melengkapi ketiga checklist serah terima dan menyelesaikan check-out.
                        </p>
                        <form
                            method="POST"
                            action="{{ route('staff.checkout.demo', $booking) }}"
                            data-confirm="Jalankan demo check-out instan? Seluruh checklist serah terima akan otomatis ditandai lengkap."
                            data-confirm-title="Demo Check-out Instan"
                            data-confirm-label="Ya, Check-out Instan"
                            class="shrink-0">
                            @csrf

                            <button
                                type="submit"
                                class="w-full sm:w-auto min-h-11 rounded-md border border-ember-600/40 bg-ember-100 hover:bg-ember-100/80 text-text px-5 text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ember-600">
                                Demo Check-out Instan
                            </button>
                        </form>
                    </div>

                @elseif ($booking->status === 'completed')
                    <div class="rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                        Reservasi ini sudah selesai. Proses check-out telah dilakukan.
                    </div>

                    @if ($booking->handover_checklist)
                        <div class="mt-5 space-y-2 text-sm">
                            <p class="font-semibold mb-2">Checklist tersimpan:</p>

                            <p>
                                {{ $booking->handover_checklist['room_clean'] ?? false ? '✓' : '✗' }}
                                Kamar Bersih
                            </p>
                            <p>
                                {{ $booking->handover_checklist['facilities_complete'] ?? false ? '✓' : '✗' }}
                                Fasilitas Lengkap
                            </p>
                            <p>
                                {{ $booking->handover_checklist['key_received'] ?? false ? '✓' : '✗' }}
                                Kunci Diterima
                            </p>
                        </div>
                    @endif

                @else
                    <div class="rounded-md bg-sunken border border-line p-4 text-sm text-text-muted">
                        Reservasi ini belum dapat diproses untuk check-in atau check-out.
                        Status saat ini: <strong>{{ $booking->status }}</strong>.
                    </div>
                @endif
            </div>
        </section>
    @else
        <div class="rounded-md border border-unpaid-fg/25 bg-unpaid-bg p-5 text-sm text-unpaid-fg mb-6">
            Reservasi dengan kode <strong>{{ $bookingCode }}</strong> tidak ditemukan.
            Periksa kembali kode booking yang dimasukkan.
        </div>
    @endif
@endif

{{-- Daftar booking operasional --}}
@php
    $statusBadges = [
        'unpaid' => ['Belum Dibayar', 'bg-unpaid-bg text-unpaid-fg'],
        'confirmed' => ['Dikonfirmasi', 'bg-confirmed-bg text-confirmed-fg'],
        'cancellation_requested' => ['Ajukan Batal', 'bg-unpaid-bg text-unpaid-fg'],
        'checked_in' => ['Check-in', 'bg-checkedin-bg text-checkedin-fg'],
        'completed' => ['Selesai', 'bg-completed-bg text-completed-fg'],
        'cancelled' => ['Dibatalkan', 'bg-cancelled-bg text-cancelled-fg'],
    ];
@endphp

<section class="mt-6 bg-surface border border-line rounded-[10px] overflow-hidden">
    <div class="p-5 border-b border-line">
        <h2 class="font-semibold text-base">Daftar Booking</h2>
        <p class="text-xs text-text-muted mt-1">
            Total {{ $bookings->total() }} reservasi. Booking siap check-in dan check-out diprioritaskan di atas.
        </p>
    </div>

    @if ($bookings->isEmpty())
        <div class="p-8 text-center text-sm text-text-muted">
            Belum ada reservasi tercatat.
        </div>
    @else
        <div class="md:hidden divide-y divide-line">
            @foreach ($bookings as $item)
                @php
                    [$statusLabel, $badgeClass] = $statusBadges[$item->status] ?? [$item->status, 'bg-sunken text-text-muted'];
                @endphp
                <article class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-mono text-xs font-semibold">{{ $item->booking_code }}</p>
                            <p class="font-semibold text-sm mt-0.5">{{ $item->guest_name }}</p>
                        </div>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold shrink-0 {{ $badgeClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                    <p class="text-xs text-text-muted">
                        {{ $item->room?->name ?? '-' }} · {{ $item->check_in_date->format('d/m/Y') }} - {{ $item->check_out_date->format('d/m/Y') }}
                    </p>
                    <a href="{{ route('staff.checkin.index', ['booking_code' => $item->booking_code]) }}"
                       class="inline-flex w-full items-center justify-center min-h-11 rounded-md border border-line-strong hover:bg-sunken text-xs font-semibold">
                        Pilih Booking
                    </a>
                </article>
            @endforeach
        </div>

        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-sunken text-text-muted text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Kode Booking</th>
                        <th class="px-5 py-3.5 font-semibold">Tamu</th>
                        <th class="px-5 py-3.5 font-semibold">Kamar</th>
                        <th class="px-5 py-3.5 font-semibold">Jadwal Menginap</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($bookings as $item)
                        @php
                            [$statusLabel, $badgeClass] = $statusBadges[$item->status] ?? [$item->status, 'bg-sunken text-text-muted'];
                        @endphp
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-xs font-semibold">{{ $item->booking_code }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium">{{ $item->guest_name }}</p>
                                <p class="text-xs text-text-muted">{{ $item->guest_phone }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-text-muted">{{ $item->room?->name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-xs text-text-muted tabular-nums whitespace-nowrap">
                                {{ $item->check_in_date->format('d/m/Y') }} - {{ $item->check_out_date->format('d/m/Y') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('staff.checkin.index', ['booking_code' => $item->booking_code]) }}"
                                   class="inline-flex items-center min-h-10 px-3.5 rounded-md border border-line-strong hover:bg-sunken text-xs font-semibold">
                                    Pilih
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-line">
            {{ $bookings->links() }}
        </div>
    @endif
</section>
@endsection
