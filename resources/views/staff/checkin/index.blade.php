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

{{-- Notifikasi --}}
@if (session('success'))
    <div class="mb-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <p class="font-semibold mb-1">Proses belum berhasil:</p>
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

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
            placeholder="Contoh: ATARA-2026-0001"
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
                        Pastikan identitas dan reservasi tamu sudah sesuai sebelum memproses check-in.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('staff.checkin.process', $booking) }}"
                        onsubmit="return confirm('Apakah Anda yakin ingin memproses check-in tamu ini?')">
                        @csrf

                        <button
                            type="submit"
                            class="min-h-11 rounded-md bg-pine-700 hover:bg-pine-600 text-white px-6 text-sm font-semibold">
                            Proses Check-in
                        </button>
                    </form>

                @elseif ($booking->status === 'checked_in')
                    <h3 class="font-semibold text-lg mb-2">Checklist Serah Terima Kamar</h3>

                    <p class="text-sm text-text-muted mb-5">
                        Pastikan ketiga kondisi berikut sudah diperiksa sebelum menyelesaikan check-out.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('staff.checkout.process', $booking) }}"
                        onsubmit="return confirm('Pastikan semua checklist telah diperiksa. Lanjutkan check-out?')">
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
                            class="min-h-11 rounded-md bg-pine-700 hover:bg-pine-600 text-white px-6 text-sm font-semibold">
                            Selesaikan Check-out
                        </button>
                    </form>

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
        <div class="rounded-md border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
            Reservasi dengan kode <strong>{{ $bookingCode }}</strong> tidak ditemukan.
            Periksa kembali kode booking yang dimasukkan.
        </div>
    @endif
@endif
@endsection
