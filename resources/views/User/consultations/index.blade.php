@extends('User.layouts.app')

@section('content')
    @php $pageTitle = 'Konsultasi'; @endphp

    <div class="page-header">
        <div class="page-title">
            <div class="title-icon"><i class="fas fa-comments"></i></div>
            <div>
                Konsultasi Service Advisor
                <small>Tanya-tanya seputar servis kendaraan Anda</small>
            </div>
        </div>
        <a href="{{ route('consultations.create') }}" class="btn-theme">
            <i class="fas fa-plus"></i> Konsultasi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert-theme">
            <i class="fas fa-circle-check"></i>{{ session('success') }}
        </div>
    @endif

    @if($consultations->isEmpty())
        <div class="glass-card">
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-comment-dots"></i></div>
                <h5>Belum Ada Konsultasi</h5>
                <p>Mulai konsultasi dengan service advisor kami untuk informasi seputar servis kendaraan.</p>
                <a href="{{ route('consultations.create') }}" class="btn-theme">
                    <i class="fas fa-comment-medical"></i> Konsultasi Sekarang
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($consultations as $consultation)
                <div class="col-md-6">
                    <a href="{{ route('consultations.show', $consultation) }}" class="d-block h-100">
                        <div class="vehicle-card">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="vc-icon" style="margin-bottom:0;">
                                        <i class="fas fa-comment-dots"></i>
                                    </div>
                                    <div>
                                        <h5 style="margin-bottom:0;">{{ $consultation->subject }}</h5>
                                        <small class="cell-label">
                                            <i class="fas fa-clock me-1"></i>{{ $consultation->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                                <span class="badge-status badge-{{ $consultation->status }}">
                                    <span class="dot"></span>{{ ucfirst($consultation->status) }}
                                </span>
                            </div>

                            <div class="vc-spec">
                                <div>
                                    <div class="spec-label">Total Pesan</div>
                                    <div class="spec-value">{{ $consultation->messages->count() }} pesan</div>
                                </div>
                                <div>
                                    <div class="spec-label">Terakhir Diperbarui</div>
                                    <div class="spec-value">{{ $consultation->updated_at->diffForHumans() }}</div>
                                </div>
                            </div>

                            <div class="vc-actions">
                                <span class="btn-ghost" style="padding:8px 18px; font-size:.78rem; margin-left:auto;">
                                    Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
@endsection
