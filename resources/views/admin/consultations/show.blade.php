<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <span class="grad-text"><i class="fa-solid fa-comments mr-2"></i>Detail Konsultasi</span>
            <a href="{{ route('admin.consultations.index') }}" class="link-app text-sm">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="panel panel-p">
            <!-- Header -->
            <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
                <div>
                    <h4 class="text-lg font-bold text-main">{{ $consultation->subject }}</h4>
                    <p class="text-sm text-sub">Dari: {{ $consultation->user->name }}</p>
                </div>
                <span class="badge
                    @if($consultation->status == 'open') b-open
                    @elseif($consultation->status == 'waiting') b-waiting
                    @else b-closed @endif">
                    {{ ucfirst($consultation->status) }}
                </span>
            </div>

            <!-- Messages -->
            <div class="space-y-4 max-h-96 overflow-y-auto mb-4">
                @foreach($messages as $message)
                    <div class="flex {{ $message->sender_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                        @php
                            $isMine = $message->sender_id == Auth::id();
                        @endphp
                        <div class="max-w-[85%] sm:max-w-md rounded-2xl px-4 py-2 {{ $isMine ? 'text-white' : 'text-main' }}"
                             style="{{ $isMine ? 'background:var(--gradient-primary);' : 'background:rgba(255,255,255,.04);border:1px solid var(--dark-border);' }}">
                            <p class="text-sm">{{ $message->message }}</p>
                            <p class="text-xs {{ $isMine ? 'opacity-70' : 'text-dim' }} mt-1">
                                {{ $message->sender->name }} • {{ $message->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Form Balas -->
            @if($consultation->status != 'closed')
                <form action="{{ route('admin.consultations.reply', $consultation) }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="message" class="input-app flex-1" placeholder="Ketik balasan..." required>
                    <button type="submit" class="btn btn-grad btn-sm">
                        <i class="fa-solid fa-paper-plane"></i> Kirim
                    </button>
                </form>

                <div class="mt-3">
                    <form action="{{ route('admin.consultations.close', $consultation) }}" method="POST">
                        @csrf
                        <button type="submit" class="link-app text-sm" style="color:#f87171;" onclick="return confirm('Yakin tutup konsultasi ini?')">
                            <i class="fa-solid fa-circle-xmark"></i> Tutup Konsultasi
                        </button>
                    </form>
                </div>
            @else
                <p class="text-sub text-sm">Konsultasi ini sudah ditutup.</p>
            @endif
        </div>
    </div>
</x-admin-layout>
