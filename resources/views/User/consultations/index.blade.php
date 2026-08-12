<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Konsultasi Service Advisor') }}
            </h2>
            <a href="{{ route('consultations.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg">
                + Konsultasi Baru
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

            @if($consultations->isEmpty())
                <div class="bg-white dark:bg-gray-800 p-10 rounded-lg shadow text-center">
                    <i class="fas fa-comments text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-600 dark:text-gray-300">Belum Ada Konsultasi</h3>
                    <p class="text-gray-500 dark:text-gray-400">Mulai konsultasi dengan admin untuk informasi servis.</p>
                    <a href="{{ route('consultations.create') }}" class="inline-block mt-4 bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg">
                        Konsultasi Sekarang
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($consultations as $consultation)
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h5 class="font-bold">{{ $consultation->subject }}</h5>
                                    <p class="text-sm text-gray-500">{{ $consultation->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    @if($consultation->status == 'open') bg-green-100 text-green-800
                                    @elseif($consultation->status == 'waiting') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($consultation->status) }}
                                </span>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('consultations.show', $consultation) }}" class="text-purple-600 hover:text-purple-900">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>