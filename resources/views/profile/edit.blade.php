@extends('User.layouts.app')

@section('content')
    @php $pageTitle = 'Profil Saya'; @endphp

    <div class="page-header">
        <div class="page-title">
            <div class="title-icon"><i class="fas fa-user-gear"></i></div>
            <div>
                Profil Saya
                <small>Kelola informasi akun Anda</small>
            </div>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-ghost">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if(session('status') === 'profile-updated' || session('status') === 'password-updated')
                <div class="alert-theme">
                    <i class="fas fa-circle-check"></i>Perubahan berhasil disimpan.
                </div>
            @endif

            {{-- ===== INFORMASI PROFIL ===== --}}
            <div class="glass-card mb-4">
                <h4 class="card-title"><i class="fas fa-id-card me-2 text-gradient"></i>Informasi Profil</h4>
                <p class="card-sub">Perbarui nama dan email akun Anda.</p>

                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama <span class="req">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email <span class="req">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 mt-4">
                        <button type="submit" class="btn-theme">
                            <i class="fas fa-floppy-disk"></i> Simpan Profil
                        </button>
                        @if(session('status') === 'profile-updated')
                            <small class="text-gradient fw-semibold">Tersimpan.</small>
                        @endif
                    </div>
                </form>
            </div>

            {{-- ===== UBAH PASSWORD ===== --}}
            <div class="glass-card mb-4">
                <h4 class="card-title"><i class="fas fa-key me-2 text-gradient"></i>Ubah Password</h4>
                <p class="card-sub">Gunakan password yang panjang dan acak agar akun lebih aman.</p>

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Password Saat Ini <span class="req">*</span></label>
                            <input type="password" name="current_password" class="form-control" autocomplete="current-password" required>
                            @error('current_password', 'updatePassword') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password Baru <span class="req">*</span></label>
                            <input type="password" name="password" class="form-control" autocomplete="new-password" required>
                            @error('password', 'updatePassword') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password <span class="req">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 mt-4">
                        <button type="submit" class="btn-theme">
                            <i class="fas fa-floppy-disk"></i> Ubah Password
                        </button>
                        @if(session('status') === 'password-updated')
                            <small class="text-gradient fw-semibold">Tersimpan.</small>
                        @endif
                    </div>
                </form>
            </div>

            {{-- ===== HAPUS AKUN ===== --}}
            <div class="glass-card">
                <h4 class="card-title"><i class="fas fa-triangle-exclamation me-2 text-gradient" style="color:#f87171;"></i>Hapus Akun</h4>
                <p class="card-sub">Setelah akun dihapus, seluruh data Anda akan terhapus permanen dan tidak dapat dikembalikan.</p>

                <button type="button" class="btn-danger-theme" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                    <i class="fas fa-trash-can"></i> Hapus Akun
                </button>
            </div>
        </div>
    </div>

    {{-- ===== MODAL KONFIRMASI HAPUS ===== --}}
    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background:#0a0a0f;border:1px solid rgba(244,63,94,.15);border-radius:24px;">
                <div class="modal-header" style="border-bottom:1px solid var(--dark-border);">
                    <h5 class="modal-title" id="deleteAccountModalLabel" style="color:#f87171;font-weight:700;">
                        <i class="fas fa-triangle-exclamation me-2"></i>Hapus Akun?
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="modal-body py-4">
                        <p class="text-light mb-3">Tindakan ini tidak dapat dibatalkan. Masukkan password Anda untuk konfirmasi penghapusan akun.</p>
                        <input type="password" name="password" class="form-control" placeholder="Password Anda" autocomplete="current-password" required>
                        @error('password', 'userDeletion') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="modal-footer" style="border-top:1px solid var(--dark-border);">
                        <button type="button" class="btn-ghost" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-danger-theme">
                            <i class="fas fa-trash-can"></i> Hapus Akun
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
