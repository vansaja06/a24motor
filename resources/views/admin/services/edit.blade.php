<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <span class="grad-text"><i class="fa-solid fa-screwdriver-wrench mr-2"></i>Edit Layanan</span>
            <a href="{{ route('admin.services.index') }}" class="link-app text-sm">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto panel panel-p">
        <form action="{{ route('admin.services.update', $service) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="label-app">Nama Layanan</label>
                    <input type="text" name="service_name" value="{{ old('service_name', $service->service_name) }}" required class="input-app">
                    @error('service_name') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label-app">Deskripsi</label>
                    <textarea name="description" rows="3" class="input-app">{{ old('description', $service->description) }}</textarea>
                    @error('description') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label-app">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $service->price) }}" min="0" required class="input-app">
                        @error('price') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label-app">Durasi (menit)</label>
                        <input type="number" name="duration" value="{{ old('duration', $service->duration) }}" min="1" required class="input-app">
                        @error('duration') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" id="is_active" {{ $service->is_active ? 'checked' : '' }} class="checkbox-app">
                    <label for="is_active" class="text-sm font-medium text-sub">Layanan aktif</label>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn btn-grad btn-sm">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-ghost btn-sm">Batal</a>
                </div>
            </div>
        </form>
    </div>
</x-admin-layout>
