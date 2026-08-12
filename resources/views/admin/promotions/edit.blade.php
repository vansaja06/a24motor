<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <span class="grad-text"><i class="fa-solid fa-tags mr-2"></i>Edit Promosi</span>
            <a href="{{ route('admin.promotions.index') }}" class="link-app text-sm">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto panel panel-p">
        <form action="{{ route('admin.promotions.update', $promotion) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="label-app">Kode Promo</label>
                    <input type="text" name="promo_code" value="{{ old('promo_code', $promotion->promo_code) }}" required class="input-app uppercase">
                    @error('promo_code') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label-app">Deskripsi</label>
                    <textarea name="description" rows="3" class="input-app">{{ old('description', $promotion->description) }}</textarea>
                    @error('description') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label-app">Diskon</label>
                        <input type="number" name="discount" value="{{ old('discount', $promotion->discount) }}" min="0" step="0.01" required class="input-app">
                        @error('discount') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label-app">Tipe Diskon</label>
                        <select name="discount_type" class="input-app">
                            <option value="percentage" {{ $promotion->discount_type === 'percentage' ? 'selected' : '' }}>Persen (%)</option>
                            <option value="fixed" {{ $promotion->discount_type === 'fixed' ? 'selected' : '' }}>Nominal (Rp)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label-app">Mulai Berlaku</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $promotion->start_date->format('Y-m-d')) }}" required class="input-app">
                        @error('start_date') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label-app">Berakhir</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $promotion->end_date->format('Y-m-d')) }}" required class="input-app">
                        @error('end_date') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" id="is_active" {{ $promotion->is_active ? 'checked' : '' }} class="checkbox-app">
                    <label for="is_active" class="text-sm font-medium text-sub">Promosi aktif</label>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn btn-grad btn-sm">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.promotions.index') }}" class="btn btn-ghost btn-sm">Batal</a>
                </div>
            </div>
        </form>
    </div>
</x-admin-layout>
