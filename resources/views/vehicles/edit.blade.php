<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Kendaraan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form action="{{ route('vehicles.update', $vehicle) }}" method="POST">
                        @csrf @method('PUT')

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Merk <span class="text-red-500">*</span></label>
                                <input type="text" name="brand" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" value="{{ old('brand', $vehicle->brand) }}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Model <span class="text-red-500">*</span></label>
                                <input type="text" name="model" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" value="{{ old('model', $vehicle->model) }}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Tahun <span class="text-red-500">*</span></label>
                                <input type="number" name="year" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" value="{{ old('year', $vehicle->year) }}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Plat Nomor <span class="text-red-500">*</span></label>
                                <input type="text" name="plate_number" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" value="{{ old('plate_number', $vehicle->plate_number) }}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">CC Mesin</label>
                                <input type="number" name="engine_cc" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" value="{{ old('engine_cc', $vehicle->engine_cc) }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Warna</label>
                                <input type="text" name="color" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" value="{{ old('color', $vehicle->color) }}">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Transmisi</label>
                                <select name="transmission" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900">
                                    <option value="">Pilih Transmisi</option>
                                    <option value="manual" {{ old('transmission', $vehicle->transmission) == 'manual' ? 'selected' : '' }}>Manual</option>
                                    <option value="automatic" {{ old('transmission', $vehicle->transmission) == 'automatic' ? 'selected' : '' }}>Automatic</option>
                                    <option value="cvt" {{ old('transmission', $vehicle->transmission) == 'cvt' ? 'selected' : '' }}>CVT</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 mt-6">
                            <a href="{{ route('vehicles.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-lg">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">Update</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>