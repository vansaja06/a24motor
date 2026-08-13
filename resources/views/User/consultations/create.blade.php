@extends('User.layouts.app')

@section('content')
    @php $pageTitle = 'Konsultasi Baru'; @endphp

    <div class="page-header">
        <div class="page-title">
            <div class="title-icon"><i class="fas fa-comment-medical"></i></div>
            <div>
                Konsultasi Baru
                <small>Ajukan pertanyaan seputar servis kendaraan Anda</small>
            </div>
        </div>
        <a href="{{ route('consultations.index') }}" class="btn-ghost">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="glass-card">
                <h4 class="card-title"><i class="fas fa-pen-to-square me-2 text-gradient"></i>Mulai Konsultasi</h4>
                <p class="card-sub">Service advisor kami akan merespons pertanyaan Anda secepatnya.</p>

                <form action="{{ route('consultations.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Subjek <span class="req">*</span></label>
                            <input type="text" name="subject" class="form-control" value="{{ old('subject') }}"
                                   placeholder="cth: Pertanyaan tentang oli mesin" required>
                            @error('subject') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Pesan <span class="req">*</span></label>
                            <textarea name="message" rows="6" class="form-control form-textarea"
                                      placeholder="Tuliskan pertanyaan Anda dengan jelas..." required>{{ old('message') }}</textarea>
                            @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                            <div class="form-hint">
                                <i class="fas fa-circle-info me-1"></i>Jelaskan detail kendaraan dan masalahnya agar mudah dijawab.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-5">
                        <a href="{{ route('consultations.index') }}" class="btn-ghost">Batal</a>
                        <button type="submit" class="btn-theme">
                            <i class="fas fa-paper-plane"></i> Kirim Konsultasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
