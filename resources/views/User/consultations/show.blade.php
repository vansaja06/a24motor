<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detail Konsultasi') }}
            </h2>
            <a href="{{ route('consultations.index') }}" class="text-purple-600 hover:text-purple-900">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <!-- Header -->
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-lg font-bold">{{ $consultation->subject }}</h4>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            @if($consultation->status == 'open') bg-green-100 text-green-800
                            @elseif($consultation->status == 'waiting') bg-yellow-100 text-yellow-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($consultation->status) }}
                        </span>
                    </div>

                    <!-- Messages -->
                    <div class="space-y-4 max-h-96 overflow-y-auto mb-4">
                        @foreach($messages as $message)
                            <div class="flex {{ $message->sender_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-xs {{ $message->sender_id == Auth::id() ? 'bg-purple-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100' }} rounded-lg px-4 py-2">
                                    <p class="text-sm">{{ $message->message }}</p>
                                    <p class="text-xs {{ $message->sender_id == Auth::id() ? 'text-purple-200' : 'text-gray-500' }} mt-1">
                                        {{ $message->sender->name }} • {{ $message->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Form Kirim Pesan -->
                    @if($consultation->status != 'closed')
                        <form action="{{ route('consultations.message', $consultation) }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="message" class="flex-1 rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900" placeholder="Ketik pesan..." required>
                            <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    @else
                        <p class="text-gray-500 text-sm">Konsultasi ini sudah ditutup.</p>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>