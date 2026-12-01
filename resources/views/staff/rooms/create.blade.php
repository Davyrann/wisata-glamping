@extends('layouts.dashboard', [
    'title' => 'Tambah Kamar',
    'subtitle' => 'Panel Staff Glamping / Tambah Kamar'
])

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('staff.rooms.index') }}" class="text-xs font-semibold text-pine-700 hover:underline inline-flex items-center min-h-10">
            ← Kembali ke Inventori Kamar
        </a>
        <h1 class="font-display text-2xl font-semibold mt-1">Tambah Kamar</h1>
        <p class="text-sm text-text-muted mt-1">Lengkapi informasi kamar glamping yang akan ditambahkan.</p>
    </div>

    <div class="bg-surface border border-line rounded-[10px] p-5 sm:p-7">
        <form action="{{ route('staff.rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold mb-2">Nama Kamar</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full min-h-11 rounded-md border border-line-strong bg-surface px-3.5 text-sm focus:outline-2 focus:outline-pine-700"
                       placeholder="Contoh: Deluxe Mountain View">
                @error('name') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold mb-2">Kategori Kamar</label>
                <input type="text" id="category" name="category" value="{{ old('category') }}" required
                       class="w-full min-h-11 rounded-md border border-line-strong bg-surface px-3.5 text-sm focus:outline-2 focus:outline-pine-700"
                       placeholder="Contoh: Deluxe Safari Tent">
                @error('category') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold mb-2">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full rounded-md border border-line-strong bg-surface p-3.5 text-sm focus:outline-2 focus:outline-pine-700"
                          placeholder="Jelaskan fasilitas dan informasi kamar...">{{ old('description') }}</textarea>
                @error('description') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="total_stock" class="block text-sm font-semibold mb-2">Jumlah Stok</label>
                    <input type="number" id="total_stock" name="total_stock" value="{{ old('total_stock', 1) }}" min="0" required
                           class="w-full min-h-11 rounded-md border border-line-strong bg-surface px-3.5 text-sm tabular-nums focus:outline-2 focus:outline-pine-700">
                    <p class="text-xs text-text-muted mt-1">Isi 0 jika kamar ingin dinonaktifkan.</p>
                    @error('total_stock') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="price_per_night" class="block text-sm font-semibold mb-2">Harga per Malam (Rp)</label>
                    <input type="number" id="price_per_night" name="price_per_night" value="{{ old('price_per_night') }}" min="0" step="1000" required
                           class="w-full min-h-11 rounded-md border border-line-strong bg-surface px-3.5 text-sm tabular-nums focus:outline-2 focus:outline-pine-700"
                           placeholder="Contoh: 850000">
                    @error('price_per_night') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="image" class="block text-sm font-semibold mb-2">Foto Kamar</label>
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full rounded-md border border-line-strong bg-surface px-3.5 py-2.5 text-sm">
                <p class="text-xs text-text-muted mt-1">Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</p>
                @error('image') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('staff.rooms.index') }}"
                   class="inline-flex items-center justify-center min-h-11 px-5 rounded-[10px] border border-line-strong text-sm font-semibold hover:bg-sunken">
                    Batal
                </a>
                <button type="submit"
                        class="min-h-11 px-5 rounded-[10px] bg-pine-700 hover:bg-pine-600 text-white text-sm font-semibold transition-colors">
                    Simpan Kamar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
