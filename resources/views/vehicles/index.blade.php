<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Data Kendaraan') }}
            </h2>
            <a href="{{ route('vehicles.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg">
                + Tambah Kendaraan
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($vehicles->isEmpty())
                <div class="bg-white dark:bg-gray-800 p-10 rounded-lg shadow text-center">
                    <i class="fas fa-car text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-600 dark:text-gray-300">Belum Ada Kendaraan</h3>
                    <p class="text-gray-500 dark:text-gray-400">Tambahkan kendaraan pertama Anda untuk mulai booking.</p>
                    <a href="{{ route('vehicles.create') }}" class="inline-block mt-4 bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg">
                        Tambah Kendaraan
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($vehicles as $vehicle)
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                            <div class="p-6">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="bg-purple-100 dark:bg-purple-900/30 p-3 rounded-full">
                                        <i class="fas fa-car text-2xl text-purple-600 dark:text-purple-400"></i>
                                    </div>
                                    <div>
                                        <h5 class="text-lg font-bold">{{ $vehicle->brand }} {{ $vehicle->model }}</h5>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $vehicle->plate_number }}</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2 text-sm">
                                    <div>
                                        <span class="text-gray-500 dark:text-gray-400">Tahun</span>
                                        <p class="font-semibold">{{ $vehicle->year }}</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-500 dark:text-gray-400">Transmisi</span>
                                        <p class="font-semibold">{{ ucfirst($vehicle->transmission ?? '-') }}</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-500 dark:text-gray-400">CC</span>
                                        <p class="font-semibold">{{ $vehicle->engine_cc ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-500 dark:text-gray-400">Warna</span>
                                        <p class="font-semibold">{{ $vehicle->color ?? '-' }}</p>
                                    </div>
                                </div>

                                <div class="flex justify-end gap-2 mt-4 pt-4 border-t dark:border-gray-700">
                                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Yakin hapus kendaraan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>