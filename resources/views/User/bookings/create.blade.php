<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Booking Servis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Pilih Kendaraan -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Kendaraan <span class="text-red-500">*</span></label>
                            <select name="vehicle_id" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                                <option value="">Pilih Kendaraan</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                        {{ $vehicle->brand }} {{ $vehicle->model }} - {{ $vehicle->plate_number }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicle_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pilih Servis -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Jenis Servis <span class="text-red-500">*</span></label>
                            <select name="service_id" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" required>
                                <option value="">Pilih Servis</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->service_name }} - Rp {{ number_format($service->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tanggal & Jam -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-1">Tanggal Servis <span class="text-red-500">*</span></label>
                                <input type="date" name="service_date" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('service_date') }}" required>
                                @error('service_date')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-1">Jam Servis <span class="text-red-500">*</span></label>
                                <input type="time" name="service_time" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" value="{{ old('service_time') }}" required>
                                @error('service_time')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Keluhan -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Keluhan <span class="text-red-500">*</span></label>
                            <textarea name="keluhan" rows="4" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" placeholder="Ceritakan keluhan kendaraan Anda..." required>{{ old('keluhan') }}</textarea>
                            @error('keluhan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Foto Keluhan -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Foto Keluhan</label>
                            <input type="file" name="foto_keluhan" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" accept="image/*">
                            <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, JPEG (Max 2MB)</p>
                            @error('foto_keluhan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tombol -->
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-lg">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">
                                <i class="fas fa-paper-plane"></i> Booking
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>