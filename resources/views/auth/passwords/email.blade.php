@extends('layouts.auth')

@section('title', 'Lupa Password - A24 MOTOCARE')
@section('subtitle', 'Kami akan mengirim link reset ke email Anda')

@section('card')
    @if (session('status'))
        <div class="alert-custom alert-success-custom">
            <i class="fas fa-check-circle"></i>{{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   placeholder="Alamat Email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-login">
            <i class="fas fa-paper-plane"></i> Kirim Link Reset
        </button>
    </form>

    <div class="auth-footer">
        <p>Ingat password? <a href="{{ route('login') }}">Kembali ke Login</a></p>
    </div>
@endsection
