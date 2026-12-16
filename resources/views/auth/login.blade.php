@extends('layouts.app')

@section('title', 'Login | SINGGAH')

@section('content')
<section class="auth-section">
    <div class="auth-card">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo-singgah.png') }}"
                 alt="Logo SINGGAH"
                 class="auth-logo">

            <h2 class="mt-3">Welcome Back!</h2>
            <p>Login untuk melanjutkan ke SINGGAH.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Masukkan username"
                       value="{{ old('username') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>
            </div>

            <div class="form-check mb-4">
                <input type="checkbox"
                       name="remember"
                       value="1"
                       class="form-check-input"
                       id="remember">
                <label class="form-check-label" for="remember">
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn btn-auth w-100">
                Login
            </button>
        </form>

        <p class="text-center mt-4 mb-0">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar di sini</a>
        </p>
    </div>
</section>
@endsection