@extends('layouts.auth')

@section('title', 'Konfirmasi Password - A24 MOTOCARE')
@section('subtitle', 'Masukkan password Anda untuk melanjutkan')

@section('card')
    <p class="auth-info">Silakan konfirmasi password Anda sebelum melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="form-group">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="Password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-login">
            <i class="fas fa-check-circle"></i> Konfirmasi Password
        </button>
    </form>

    <div class="auth-footer">
        @if (Route::has('password.request'))
            <p>Lupa password? <a href="{{ route('password.request') }}">Reset Password</a></p>
        @endif
    </div>
@endsection
