@extends('layouts.app')

@section('title', 'Admin Login | SINGGAH')

@section('content')
<section class="auth-section">
    <div class="auth-card">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo-singgah.png') }}"
                 alt="Logo SINGGAH"
                 class="auth-logo">

            <h2 class="mt-3">Administrator Login</h2>
            <p>Silakan login untuk mengelola data menu SINGGAH.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username Administrator</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Masukkan username admin"
                       value="{{ old('username') }}"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>
            </div>

            <button type="submit" class="btn btn-auth w-100">
                <i class="bi bi-shield-lock me-2"></i>
                Login Administrator
            </button>
        </form>

        <p class="text-center mt-4 mb-0">
            <a href="{{ route('home') }}">Kembali ke halaman utama</a>
        </p>
    </div>
</section>
@endsection
