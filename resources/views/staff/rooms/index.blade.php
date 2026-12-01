@extends('layouts.dashboard', [
    'title' => 'Inventori Kamar',
    'subtitle' => 'Panel Staff Glamping / Inventori Kamar'
])

@section('content')
<div class="mb-7 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <p class="text-xs tracking-[0.14em] uppercase text-text-muted mb-2">
            Operasional Staf
        </p>
        <h1 class="font-display text-[clamp(1.8rem,3vw,2.5rem)] font-semibold leading-tight">
            Inventori Kamar
        </h1>
        <p class="text-sm text-text-muted mt-2">
            Kelola nama, kategori, stok, harga, dan foto kamar glamping.
        </p>
    </div>

    <a href="{{ route('staff.rooms.create') }}"
       class="inline-flex items-center justify-center w-full sm:w-auto px-5 min-h-11 rounded-[10px] bg-pine-700 hover:bg-pine-600 text-white text-sm font-semibold transition-colors">
        + Tambah Kamar
    </a>
</div>

<section class="bg-surface border border-line rounded-[10px] overflow-hidden">
    <div class="p-5 border-b border-line">
        <h2 class="font-semibold text-base">Daftar Kamar</h2>
        <p class="text-xs text-text-muted mt-1">
            Total {{ $rooms->total() }} tipe kamar terdaftar.
        </p>
    </div>

    @if ($rooms->isEmpty())
        <div class="p-10 text-center">
            <p class="font-semibold">Belum ada data kamar.</p>
            <p class="text-sm text-text-muted mt-2">
                Tambahkan kamar untuk mulai mengelola inventori.
            </p>
        </div>
    @else
        <div class="md:hidden divide-y divide-line">
            @foreach ($rooms as $room)
                <article class="p-4 space-y-3">
                    <div class="flex items-start gap-3">
                        @if ($room->image_path)
                            <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-16 h-16 rounded-md object-cover shrink-0 bg-sunken">
                        @else
                            <div class="w-16 h-16 rounded-md bg-sunken flex items-center justify-center text-text-muted text-xs shrink-0">No Foto</div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-semibold text-sm leading-snug">{{ $room->name }}</h3>
                                @if ($room->total_stock > 0)
                                    <span class="px-2.5 py-0.5 rounded-full bg-confirmed-bg text-confirmed-fg text-[11px] font-semibold shrink-0">Aktif</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-cancelled-bg text-cancelled-fg text-[11px] font-semibold shrink-0">Nonaktif</span>
                                @endif
                            </div>
                            <p class="text-xs text-text-muted mt-0.5">{{ $room->category }}</p>
                            <p class="text-xs text-text-muted mt-1 tabular-nums">
                                Stok: <strong class="text-text">{{ $room->total_stock }} unit</strong> · Rp {{ number_format((float) $room->price_per_night, 0, ',', '.') }}/malam
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('staff.rooms.edit', $room) }}"
                           class="flex-1 inline-flex items-center justify-center min-h-11 px-3 rounded-md border border-line-strong hover:bg-sunken text-xs font-semibold">
                            Edit
                        </a>
                        <form action="{{ route('staff.rooms.destroy', $room) }}" method="POST" class="flex-1"
                              data-confirm="Yakin ingin menghapus kamar ini?"
                              data-confirm-title="Hapus Kamar"
                              data-confirm-label="Ya, Hapus"
                              data-confirm-tone="danger">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full min-h-11 px-3 rounded-md border border-cancelled-fg/30 text-cancelled-fg hover:bg-cancelled-bg text-xs font-semibold">
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-sunken text-text-muted text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Kamar</th>
                        <th class="px-5 py-3.5 font-semibold">Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Stok</th>
                        <th class="px-5 py-3.5 font-semibold">Harga / Malam</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($rooms as $room)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($room->image_path)
                                        <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-14 h-14 rounded-md object-cover shrink-0 bg-sunken">
                                    @else
                                        <div class="w-14 h-14 rounded-md bg-sunken flex items-center justify-center text-text-muted shrink-0">
                                            <span class="text-xs">No Foto</span>
                                        </div>
                                    @endif
                                    <span class="font-semibold">{{ $room->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-text-muted">{{ $room->category }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ $room->total_stock }} unit</td>
                            <td class="px-5 py-4 tabular-nums whitespace-nowrap">Rp {{ number_format((float) $room->price_per_night, 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                @if ($room->total_stock > 0)
                                    <span class="px-2.5 py-1 rounded-full bg-confirmed-bg text-confirmed-fg text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-cancelled-bg text-cancelled-fg text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('staff.rooms.edit', $room) }}"
                                       class="inline-flex items-center min-h-10 px-3 rounded-md border border-line-strong hover:bg-sunken text-xs font-semibold">
                                        Edit
                                    </a>
                                    <form action="{{ route('staff.rooms.destroy', $room) }}" method="POST"
                                          data-confirm="Yakin ingin menghapus kamar ini?"
                                          data-confirm-title="Hapus Kamar"
                                          data-confirm-label="Ya, Hapus"
                                          data-confirm-tone="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="min-h-10 px-3 rounded-md border border-cancelled-fg/30 text-cancelled-fg hover:bg-cancelled-bg text-xs font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-line">
            {{ $rooms->links() }}
        </div>
    @endif
</section>
@endsection
