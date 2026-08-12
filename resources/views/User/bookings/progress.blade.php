<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Progress Servis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-6">

                    <!-- Detail Booking -->
                    <h4 class="text-lg font-bold mb-4">Detail Booking</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Layanan</p>
                            <p class="font-semibold">{{ $booking->service->service_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Kendaraan</p>
                            <p class="font-semibold">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tanggal Servis</p>
                            <p class="font-semibold">{{ $booking->service_date->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($booking->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($booking->status == 'confirmed') bg-blue-100 text-blue-800
                                @elseif($booking->status == 'in_progress') bg-purple-100 text-purple-800
                                @elseif($booking->status == 'completed') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Antrean</p>
                            <p class="font-semibold">{{ $booking->queue_number ?? 'Belum ditentukan' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Estimasi Biaya</p>
                            <p class="font-semibold">Rp {{ number_format($booking->estimated_cost ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    @if($booking->foto_keluhan)
                        <div class="mt-4">
                            <p class="text-sm text-gray-500">Foto Keluhan</p>
                            <img src="{{ Storage::url($booking->foto_keluhan) }}" class="w-48 h-48 object-cover rounded-lg mt-1">
                        </div>
                    @endif

                </div>
            </div>

            <!-- Progress Timeline -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h4 class="text-lg font-bold mb-4">Timeline Progress</h4>

                    @if($progress->isEmpty())
                        <p class="text-gray-500 text-center py-4">Belum ada update progress</p>
                    @else
                        <div class="space-y-4">
                            @foreach($progress as $item)
                                <div class="flex gap-4 items-start">
                                    <div class="w-3 h-3 bg-purple-600 rounded-full mt-2"></div>
                                    <div>
                                        <p class="font-semibold">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</p>
                                        <p class="text-sm text-gray-500">{{ $item->created_at->format('d/m/Y H:i') }}</p>
                                        @if($item->description)
                                            <p class="text-sm text-gray-600 mt-1">{{ $item->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('booking.history') }}" class="text-purple-600 hover:text-purple-900">
                    <i class="fas fa-arrow-left"></i> Kembali ke Riwayat
                </a>
            </div>

        </div>
    </div>
</x-app-layout>