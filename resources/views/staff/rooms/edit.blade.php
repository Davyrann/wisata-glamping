@extends('layouts.dashboard', [
    'title' => 'Edit Kamar',
    'subtitle' => 'Perbarui informasi inventori kamar glamping'
])

@section('content')
<div class="mb-6">
    <a href="{{ route('staff.rooms.index') }}"
       class="text-sm text-text-muted hover:underline">
        ← Kembali ke Inventori Kamar
    </a>

    <h1 class="font-display text-2xl font-semibold mt-3">
        Edit Kamar
    </h1>
    <p class="text-sm text-text-muted mt-2">
        Perbarui informasi kamar: {{ $room->name }}
    </p>
</div>

@if ($errors->any())
    <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
        <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-surface border border-line rounded-xl p-5 sm:p-7 shadow-sm">
    <form action="{{ route('staff.rooms.update', $room) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-semibold mb-2">
                Nama Kamar
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $room->name) }}"
                required
                class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
            >
        </div>

        <div>
            <label for="category" class="block text-sm font-semibold mb-2">
                Kategori Kamar
            </label>
            <input
                type="text"
                id="category"
                name="category"
                value="{{ old('category', $room->category) }}"
                required
                class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
            >
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold mb-2">
                Deskripsi
            </label>
            <textarea
                id="description"
                name="description"
                rows="4"
                required
                class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
            >{{ old('description', $room->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="total_stock" class="block text-sm font-semibold mb-2">
                    Jumlah Stok
                </label>
                <input
                    type="number"
                    id="total_stock"
                    name="total_stock"
                    value="{{ old('total_stock', $room->total_stock) }}"
                    min="0"
                    required
                    class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
                >
                <p class="text-xs text-text-muted mt-1">
                    Stok tidak boleh lebih rendah dari jumlah kamar yang sedang terpakai.
                </p>
            </div>

            <div>
                <label for="price_per_night" class="block text-sm font-semibold mb-2">
                    Harga per Malam (Rp)
                </label>
                <input
                    type="number"
                    id="price_per_night"
                    name="price_per_night"
                    value="{{ old('price_per_night', (float) $room->price_per_night) }}"
                    min="0"
                    step="1000"
                    required
                    class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
                >
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">
                Foto Saat Ini
            </label>

            @if ($room->image_path)
                <img
                    src="{{ asset('storage/' . $room->image_path) }}"
                    alt="{{ $room->name }}"
                    class="w-40 h-32 rounded-lg object-cover mb-3"
                >
            @else
                <p class="text-sm text-text-muted mb-3">
                    Belum ada foto kamar.
                </p>
            @endif

            <label for="image" class="block text-sm font-semibold mb-2">
                Ganti Foto Kamar
            </label>
            <input
                type="file"
                id="image"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
                class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
            >
            <p class="text-xs text-text-muted mt-1">
                Kosongkan jika tidak ingin mengganti foto. Maksimal 5 MB.
            </p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-line">
            <a href="{{ route('staff.rooms.index') }}"
               class="px-5 py-3 rounded-lg border border-line text-sm font-semibold text-center hover:bg-sunken">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-3 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
