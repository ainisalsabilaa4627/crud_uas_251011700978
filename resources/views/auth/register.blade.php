    @extends('layouts.app')

    @section('title', 'Register | SINGGAH')

    @section('content')
    <section class="auth-section">
        <div class="auth-card">
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo-singgah.png') }}"
                    alt="Logo SINGGAH"
                    class="auth-logo">

                <h2 class="mt-3">Create Account</h2>
                <p>Daftar akun untuk bergabung dengan SINGGAH.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text"
                        name="name"
                        class="form-control"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('name') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text"
                        name="username"
                        class="form-control"
                        placeholder="Buat username"
                        value="{{ old('username') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required>
                </div>

                <button type="submit" class="btn btn-auth w-100">
                    Daftar Sekarang
                </button>
            </form>

            <p class="text-center mt-4 mb-0">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login di sini</a>
            </p>
        </div>
    </section>
    @endsection