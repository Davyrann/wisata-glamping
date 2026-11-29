@extends('layouts.dashboard', [
    'title' => 'Tambah Kamar',
    'subtitle' => 'Tambahkan data inventori kamar glamping'
])

@section('content')
<div class="mb-6">
    <a href="{{ route('staff.rooms.index') }}"
       class="text-sm text-text-muted hover:underline">
        ← Kembali ke Inventori Kamar
    </a>

    <h1 class="font-display text-2xl font-semibold mt-3">
        Tambah Kamar
    </h1>
    <p class="text-sm text-text-muted mt-2">
        Lengkapi informasi kamar yang akan ditambahkan.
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
    <form action="{{ route('staff.rooms.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold mb-2">
                Nama Kamar
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
                placeholder="Contoh: Deluxe Mountain View"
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
                value="{{ old('category') }}"
                required
                class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
                placeholder="Contoh: Deluxe, Standard, Family"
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
                placeholder="Jelaskan fasilitas dan informasi kamar..."
            >{{ old('description') }}</textarea>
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
                    value="{{ old('total_stock', 1) }}"
                    min="0"
                    required
                    class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
                >
                <p class="text-xs text-text-muted mt-1">
                    Isi 0 jika kamar ingin dinonaktifkan.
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
                    value="{{ old('price_per_night') }}"
                    min="0"
                    step="1000"
                    required
                    class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
                    placeholder="Contoh: 350000"
                >
            </div>
        </div>

        <div>
            <label for="image" class="block text-sm font-semibold mb-2">
                Foto Kamar
            </label>
            <input
                type="file"
                id="image"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
                class="w-full rounded-lg border border-line bg-surface px-4 py-3 text-sm"
            >
            <p class="text-xs text-text-muted mt-1">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
            </p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-line">
            <a href="{{ route('staff.rooms.index') }}"
               class="px-5 py-3 rounded-lg border border-line text-sm font-semibold text-center hover:bg-sunken">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-3 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90">
                Simpan Kamar
            </button>
        </div>
    </form>
</div>
@endsection