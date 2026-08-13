@extends('layouts.auth')

@section('title', 'Verifikasi Email - A24 MOTOCARE')
@section('subtitle', 'Konfirmasi alamat email Anda')

@section('card')
    @if (session('resent'))
        <div class="alert-custom alert-success-custom">
            <i class="fas fa-check-circle"></i>Link verifikasi baru telah dikirim ke email Anda.
        </div>
    @endif

    <div class="auth-info">
        Sebelum melanjutkan, silakan cek email Anda untuk link verifikasi.
        Jika Anda tidak menerima email,
        <form method="POST" action="{{ route('verification.send') }}" class="d-inline">
            @csrf
            <button type="submit" class="auth-info" style="background:none;border:none;color:var(--primary-light);font-weight:600;text-decoration:underline;padding:0;display:inline;">
                klik di sini untuk mengirim ulang
            </button>.
        </form>
    </div>

    <div class="auth-footer">
        <p>Sudah terverifikasi? <a href="{{ route('login') }}">Kembali ke Login</a></p>
    </div>
@endsection
