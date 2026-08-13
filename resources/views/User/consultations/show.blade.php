@extends('User.layouts.app')

@section('content')
    @php $pageTitle = 'Detail Konsultasi'; @endphp

    <div class="page-header">
        <div class="page-title">
            <div class="title-icon"><i class="fas fa-comments"></i></div>
            <div>
                Detail Konsultasi
                <small>{{ $consultation->created_at->format('d/m/Y H:i') }}</small>
            </div>
        </div>
        <a href="{{ route('consultations.index') }}" class="btn-ghost">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert-theme">
            <i class="fas fa-circle-check"></i>{{ session('success') }}
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-4">
                    <div>
                        <h4 class="card-title mb-1">{{ $consultation->subject }}</h4>
                        <span class="badge-status badge-{{ $consultation->status }}">
                            <span class="dot"></span>{{ ucfirst($consultation->status) }}
                        </span>
                    </div>
                    <div class="text-end">
                        <div class="cell-label">Percakapan</div>
                        <small class="mono text-gradient fw-bold">{{ $messages->count() }} pesan</small>
                    </div>
                </div>

                <div class="chat-box" id="chatBox">
                    @forelse($messages as $message)
                        @if($message->sender_id == Auth::id())
                            <div class="chat-bubble chat-mine">
                                {{ $message->message }}
                                <div class="chat-meta justify-content-end">
                                    <span>{{ $message->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                        @else
                            <div class="d-flex gap-2 align-items-end" style="max-width:min(85%, 560px);">
                                <div class="chat-avatar">
                                    {{ strtoupper(substr($message->sender->name ?? 'A24', 0, 1)) }}
                                </div>
                                <div class="chat-bubble chat-theirs">
                                    {{ $message->message }}
                                    <div class="chat-meta">
                                        <span>{{ $message->sender->name ?? 'Service Advisor' }}</span>
                                        <span>•</span>
                                        <span>{{ $message->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="empty-state py-4">
                            <div class="empty-icon"><i class="fas fa-comment-slash"></i></div>
                            <h5>Belum Ada Pesan</h5>
                            <p>Mulai percakapan dengan mengirim pesan pertama Anda.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Form Kirim Pesan -->
                @if($consultation->status != 'closed')
                    <form action="{{ route('consultations.message', $consultation) }}" method="POST" class="mt-2">
                        @csrf
                        <div class="d-flex gap-2 align-items-center">
                            <input type="text" name="message" class="form-control flex-grow-1"
                                   placeholder="Ketik pesan Anda..." required>
                            <button type="submit" class="btn-theme" style="padding:12px 18px; flex-shrink:0;">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                @else
                    <div class="d-flex align-items-center gap-2 mt-2 p-3 rounded-4"
                         style="background: rgba(156,163,175,.05); border:1px solid rgba(156,163,175,.12);">
                        <i class="fas fa-lock text-muted"></i>
                        <small class="text-muted">Konsultasi ini telah ditutup.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chatBox = document.getElementById('chatBox');
            if (chatBox) {
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        });
    </script>
@endsection
