@extends('layouts.auth')

@section('title', 'Reset Password - A24 MOTOCARE')
@section('subtitle', 'Buat password baru untuk akun Anda')

@section('card')
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   placeholder="Alamat Email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="Password Baru" required autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" name="password_confirmation" class="form-control"
                   placeholder="Konfirmasi Password" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn-login">
            <i class="fas fa-key"></i> Reset Password
        </button>
    </form>

    <div class="auth-footer">
        <p>Ingat password? <a href="{{ route('login') }}">Kembali ke Login</a></p>
    </div>
@endsection
