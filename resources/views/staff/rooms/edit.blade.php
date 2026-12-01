@extends('layouts.dashboard', [
    'title' => 'Edit Kamar',
    'subtitle' => 'Panel Staff Glamping / Edit Kamar'
])

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('staff.rooms.index') }}" class="text-xs font-semibold text-pine-700 hover:underline inline-flex items-center min-h-10">
            ← Kembali ke Inventori Kamar
        </a>
        <h1 class="font-display text-2xl font-semibold mt-1">Edit Kamar</h1>
        <p class="text-sm text-text-muted mt-1">Perbarui informasi kamar: {{ $room->name }}</p>
    </div>

    <div class="bg-surface border border-line rounded-[10px] p-5 sm:p-7">
        <form action="{{ route('staff.rooms.update', $room) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold mb-2">Nama Kamar</label>
                <input type="text" id="name" name="name" value="{{ old('name', $room->name) }}" required
                       class="w-full min-h-11 rounded-md border border-line-strong bg-surface px-3.5 text-sm focus:outline-2 focus:outline-pine-700">
                @error('name') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold mb-2">Kategori Kamar</label>
                <input type="text" id="category" name="category" value="{{ old('category', $room->category) }}" required
                       class="w-full min-h-11 rounded-md border border-line-strong bg-surface px-3.5 text-sm focus:outline-2 focus:outline-pine-700">
                @error('category') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold mb-2">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full rounded-md border border-line-strong bg-surface p-3.5 text-sm focus:outline-2 focus:outline-pine-700">{{ old('description', $room->description) }}</textarea>
                @error('description') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="total_stock" class="block text-sm font-semibold mb-2">Jumlah Stok</label>
                    <input type="number" id="total_stock" name="total_stock" value="{{ old('total_stock', $room->total_stock) }}" min="0" required
                           class="w-full min-h-11 rounded-md border border-line-strong bg-surface px-3.5 text-sm tabular-nums focus:outline-2 focus:outline-pine-700">
                    <p class="text-xs text-text-muted mt-1">Stok tidak boleh lebih rendah dari jumlah kamar yang sedang terpakai.</p>
                    @error('total_stock') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="price_per_night" class="block text-sm font-semibold mb-2">Harga per Malam (Rp)</label>
                    <input type="number" id="price_per_night" name="price_per_night" value="{{ old('price_per_night', (float) $room->price_per_night) }}" min="0" step="1000" required
                           class="w-full min-h-11 rounded-md border border-line-strong bg-surface px-3.5 text-sm tabular-nums focus:outline-2 focus:outline-pine-700">
                    @error('price_per_night') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <p class="block text-sm font-semibold mb-2">Foto Saat Ini</p>
                @if ($room->image_path)
                    <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-40 h-32 rounded-md object-cover border border-line mb-3 bg-sunken">
                @else
                    <p class="text-sm text-text-muted mb-3">Belum ada foto kamar.</p>
                @endif

                <label for="image" class="block text-sm font-semibold mb-2">Ganti Foto Kamar</label>
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full rounded-md border border-line-strong bg-surface px-3.5 py-2.5 text-sm">
                <p class="text-xs text-text-muted mt-1">Kosongkan jika tidak ingin mengganti foto. Maksimal 5 MB.</p>
                @error('image') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('staff.rooms.index') }}"
                   class="inline-flex items-center justify-center min-h-11 px-5 rounded-[10px] border border-line-strong text-sm font-semibold hover:bg-sunken">
                    Batal
                </a>
                <button type="submit"
                        class="min-h-11 px-5 rounded-[10px] bg-pine-700 hover:bg-pine-600 text-white text-sm font-semibold transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
