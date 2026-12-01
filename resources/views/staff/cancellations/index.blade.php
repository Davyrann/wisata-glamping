@extends('layouts.dashboard', [
    'title' => 'Manajemen Pembatalan',
    'subtitle' => 'Panel Staff Glamping / Pembatalan Reservasi'
])

@section('content')
<div class="mb-7">
    <p class="text-xs tracking-[0.14em] uppercase text-text-muted mb-2">
        Operasional Staf
    </p>
    <h1 class="font-display text-[clamp(1.8rem,3vw,2.5rem)] font-semibold leading-tight">
        Manajemen Pembatalan
    </h1>
    <p class="mt-2 text-sm text-text-muted">
        Kelola pengajuan pembatalan reservasi dari pelanggan dan verifikasi nominal refund administratif.
    </p>
</div>

<section class="bg-surface border border-line rounded-[10px] overflow-hidden">
    <div class="border-b border-line px-5 py-4">
        <h2 class="font-semibold text-base">Daftar Pengajuan</h2>
        <p class="mt-1 text-xs text-text-muted">
            Total {{ $cancellations->total() }} pengajuan pembatalan.
        </p>
    </div>

    @if ($cancellations->isEmpty())
        <div class="p-10 text-center text-sm text-text-muted">
            Belum ada pengajuan pembatalan reservasi.
        </div>
    @else
        {{-- Tampilan Kartu Mobile --}}
        <div class="md:hidden divide-y divide-line">
            @foreach ($cancellations as $cancellation)
                <article class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-mono text-xs font-semibold">{{ $cancellation->booking?->booking_code ?? '-' }}</p>
                            <p class="font-semibold text-sm mt-0.5">{{ $cancellation->user?->name ?? '-' }}</p>
                            <p class="text-xs text-text-muted truncate">{{ $cancellation->user?->email ?? '-' }}</p>
                        </div>
                        @if ($cancellation->status === 'pending')
                            <span class="inline-flex whitespace-nowrap rounded-full bg-unpaid-bg px-2.5 py-0.5 text-[11px] font-semibold text-unpaid-fg shrink-0">Menunggu</span>
                        @elseif ($cancellation->status === 'approved')
                            <span class="inline-flex whitespace-nowrap rounded-full bg-confirmed-bg px-2.5 py-0.5 text-[11px] font-semibold text-confirmed-fg shrink-0">Disetujui</span>
                        @elseif ($cancellation->status === 'rejected')
                            <span class="inline-flex whitespace-nowrap rounded-full bg-cancelled-bg px-2.5 py-0.5 text-[11px] font-semibold text-cancelled-fg shrink-0">Ditolak</span>
                        @else
                            <span class="inline-flex whitespace-nowrap rounded-full bg-sunken px-2.5 py-0.5 text-[11px] font-semibold text-text-muted shrink-0">{{ $cancellation->status }}</span>
                        @endif
                    </div>

                    <div class="text-xs text-text-muted space-y-1">
                        <p>
                            <strong class="text-text">{{ $cancellation->booking?->room?->name ?? 'Kamar tidak tersedia' }}</strong>
                            @if ($cancellation->booking)
                                ({{ max(1, (int) ($cancellation->booking->quantity ?? 1)) }} unit) · {{ $cancellation->booking->check_in_date->format('d/m/Y') }} - {{ $cancellation->booking->check_out_date->format('d/m/Y') }}
                            @endif
                        </p>
                        <p class="whitespace-pre-line wrap-break-word text-text">{{ $cancellation->reason }}</p>
                        <p class="tabular-nums">
                            Refund: <strong class="text-text">Rp {{ number_format((float) $cancellation->refund_amount, 0, ',', '.') }}</strong> ({{ $cancellation->refund_percentage }}%)
                        </p>
                        @if ($cancellation->admin_note)
                            <p class="text-text"><strong>Catatan staf:</strong> {{ $cancellation->admin_note }}</p>
                        @endif
                        @if ($cancellation->reviewed_at)
                            <p>Diproses {{ $cancellation->reviewed_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB oleh {{ $cancellation->reviewer?->name ?? '-' }}</p>
                        @endif
                    </div>

                    @if ($cancellation->status === 'pending')
                        <form method="POST" action="{{ route('staff.cancellations.approve', $cancellation) }}" class="space-y-2.5 pt-1">
                            @csrf
                            <label class="block text-[11px] font-semibold text-text-muted">
                                Catatan administrasi / refund (opsional)
                                <textarea name="admin_note" rows="2" maxlength="1000" placeholder="Mis. Refund diproses tunai/transfer manual..."
                                          class="mt-1 w-full rounded-md border border-line-strong bg-surface px-2.5 py-2 text-xs text-text focus:outline-2 focus:outline-pine-700">{{ old('admin_note') }}</textarea>
                            </label>
                            <div class="flex gap-2">
                                <button type="submit"
                                        formaction="{{ route('staff.cancellations.approve', $cancellation) }}"
                                        data-confirm="Setujui pembatalan reservasi ini?"
                                        data-confirm-title="Setujui Pembatalan"
                                        data-confirm-label="Ya, Setujui"
                                        class="flex-1 min-h-11 rounded-md bg-pine-700 hover:bg-pine-600 px-3 text-xs font-semibold text-white transition-colors">
                                    Setujui
                                </button>
                                <button type="submit"
                                        formaction="{{ route('staff.cancellations.reject', $cancellation) }}"
                                        data-confirm="Tolak pengajuan pembatalan ini?"
                                        data-confirm-title="Tolak Pembatalan"
                                        data-confirm-label="Ya, Tolak"
                                        data-confirm-tone="danger"
                                        class="flex-1 min-h-11 rounded-md border border-cancelled-fg/35 text-cancelled-fg hover:bg-cancelled-bg px-3 text-xs font-semibold transition-colors">
                                    Tolak
                                </button>
                            </div>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>

        {{-- Tampilan Tabel Desktop --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-sunken text-xs uppercase text-text-muted">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Pelanggan</th>
                        <th class="px-5 py-3.5 font-semibold">Reservasi</th>
                        <th class="px-5 py-3.5 font-semibold">Alasan</th>
                        <th class="px-5 py-3.5 font-semibold">Estimasi Refund</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($cancellations as $cancellation)
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-semibold">{{ $cancellation->user?->name ?? '-' }}</p>
                                <p class="mt-1 text-xs text-text-muted">{{ $cancellation->user?->email ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-mono font-semibold text-xs">{{ $cancellation->booking?->booking_code ?? '-' }}</p>
                                <p class="mt-1 text-xs text-text-muted">{{ $cancellation->booking?->room?->name ?? 'Kamar tidak tersedia' }}@if ($cancellation->booking) ({{ max(1, (int) ($cancellation->booking->quantity ?? 1)) }} unit)@endif</p>
                                @if ($cancellation->booking)
                                    <p class="mt-1 text-xs text-text-muted tabular-nums">
                                        {{ $cancellation->booking->check_in_date->format('d/m/Y') }} - {{ $cancellation->booking->check_out_date->format('d/m/Y') }}
                                    </p>
                                @endif
                            </td>
                            <td class="max-w-xs px-5 py-4">
                                <p class="whitespace-pre-line wrap-break-word text-text-muted text-xs leading-relaxed">{{ $cancellation->reason }}</p>
                                @if ($cancellation->admin_note)
                                    <p class="mt-2 text-xs text-text wrap-break-word"><strong>Catatan staf:</strong> {{ $cancellation->admin_note }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 tabular-nums whitespace-nowrap">
                                <p class="font-semibold">Rp {{ number_format((float) $cancellation->refund_amount, 0, ',', '.') }}</p>
                                <p class="mt-1 text-xs text-text-muted">{{ $cancellation->refund_percentage }}% dari biaya kamar</p>
                            </td>
                            <td class="px-5 py-4">
                                @if ($cancellation->status === 'pending')
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-unpaid-bg px-2.5 py-1 text-xs font-semibold text-unpaid-fg">Menunggu</span>
                                @elseif ($cancellation->status === 'approved')
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-confirmed-bg px-2.5 py-1 text-xs font-semibold text-confirmed-fg">Disetujui</span>
                                @elseif ($cancellation->status === 'rejected')
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-cancelled-bg px-2.5 py-1 text-xs font-semibold text-cancelled-fg">Ditolak</span>
                                @else
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-sunken px-2.5 py-1 text-xs font-semibold text-text-muted">{{ $cancellation->status }}</span>
                                @endif

                                @if ($cancellation->reviewed_at)
                                    <p class="mt-2 text-xs text-text-muted tabular-nums">
                                        Diproses: {{ $cancellation->reviewed_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                    </p>
                                    <p class="text-xs text-text-muted">Oleh: {{ $cancellation->reviewer?->name ?? '-' }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if ($cancellation->status === 'pending')
                                    <form method="POST" action="{{ route('staff.cancellations.approve', $cancellation) }}" class="inline-flex flex-col gap-2 w-56 text-left">
                                        @csrf
                                        <textarea name="admin_note" rows="2" maxlength="1000" aria-label="Catatan administrasi untuk {{ $cancellation->booking?->booking_code ?? 'pengajuan' }}"
                                                  placeholder="Catatan refund/administrasi (opsional)..."
                                                  class="w-full rounded-md border border-line-strong bg-surface px-2.5 py-1.5 text-xs text-text focus:outline-2 focus:outline-pine-700">{{ old('admin_note') }}</textarea>
                                        <div class="flex gap-2">
                                            <button type="submit"
                                                    formaction="{{ route('staff.cancellations.approve', $cancellation) }}"
                                                    data-confirm="Setujui pembatalan reservasi ini?"
                                                    data-confirm-title="Setujui Pembatalan"
                                                    data-confirm-label="Ya, Setujui"
                                                    class="flex-1 min-h-10 rounded-md bg-pine-700 hover:bg-pine-600 px-3 text-xs font-semibold text-white transition-colors">
                                                Setujui
                                            </button>
                                            <button type="submit"
                                                    formaction="{{ route('staff.cancellations.reject', $cancellation) }}"
                                                    data-confirm="Tolak pengajuan pembatalan ini?"
                                                    data-confirm-title="Tolak Pembatalan"
                                                    data-confirm-label="Ya, Tolak"
                                                    data-confirm-tone="danger"
                                                    class="flex-1 min-h-10 rounded-md border border-cancelled-fg/35 text-cancelled-fg hover:bg-cancelled-bg px-3 text-xs font-semibold transition-colors">
                                                Tolak
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <span class="text-xs text-text-faint">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-line px-5 py-4">
            {{ $cancellations->links() }}
        </div>
    @endif
</section>
@endsection
