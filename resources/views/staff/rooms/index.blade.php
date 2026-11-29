@extends('layouts.dashboard', [
    'title' => 'Inventori Kamar',
    'subtitle' => 'Kelola data kamar dan ketersediaan glamping'
])

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <p class="text-xs tracking-[0.14em] uppercase text-text-muted mb-2">
            Operasional Staf
        </p>
        <h1 class="font-display text-2xl sm:text-3xl font-semibold">
            Inventori Kamar
        </h1>
        <p class="text-sm text-text-muted mt-2">
            Kelola nama, kategori, stok, harga, dan foto kamar.
        </p>
    </div>

    <a href="{{ route('staff.rooms.create') }}"
       class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90 transition">
        + Tambah Kamar
    </a>
</div>

@if (session('success'))
    <div class="mb-5 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
        {{ session('error') }}
    </div>
@endif

<div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
    <div class="p-5 border-b border-line">
        <h2 class="font-semibold text-lg">Daftar Kamar</h2>
        <p class="text-sm text-text-muted mt-1">
            Total {{ $rooms->total() }} data kamar.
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
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-sunken text-text-muted">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Kamar</th>
                        <th class="px-5 py-4 font-semibold">Kategori</th>
                        <th class="px-5 py-4 font-semibold">Stok</th>
                        <th class="px-5 py-4 font-semibold">Harga / Malam</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($rooms as $room)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3 min-w-[190px]">
                                    @if ($room->image_path)
                                        <img
                                            src="{{ asset('storage/' . $room->image_path) }}"
                                            alt="{{ $room->name }}"
                                            class="w-14 h-14 rounded-lg object-cover"
                                        >
                                    @else
                                        <div class="w-14 h-14 rounded-lg bg-sunken flex items-center justify-center text-text-muted">
                                            <span class="text-xs">No Foto</span>
                                        </div>
                                    @endif

                                    <span class="font-semibold">{{ $room->name }}</span>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                {{ $room->category }}
                            </td>

                            <td class="px-5 py-4 tabular-nums">
                                {{ $room->total_stock }} unit
                            </td>

                            <td class="px-5 py-4 tabular-nums whitespace-nowrap">
                                Rp{{ number_format((float) $room->price_per_night, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($room->total_stock > 0)
                                    <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('staff.rooms.edit', $room) }}"
                                        class="px-3 py-2 rounded-lg border border-line hover:bg-sunken text-xs font-semibold"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('staff.rooms.destroy', $room) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kamar ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="px-3 py-2 rounded-lg border border-red-200 text-red-700 hover:bg-red-50 text-xs font-semibold"
                                        >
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
</div>
@endsection
