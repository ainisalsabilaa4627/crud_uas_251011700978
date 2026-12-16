@extends('layouts.admin')

@section('title', 'Tambah User | SINGGAH')

@section('content')
<section class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold" style="color: #194619;">
            Tambah User Baru
        </h2>
        <p class="text-muted">
            Buat akun pengguna baru SINGGAH.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Masukkan nama lengkap"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username"
                               class="form-control"
                               value="{{ old('username') }}"
                               placeholder="Buat username"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="Masukkan email"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Role Akun</label>
                        <select name="role" class="form-select" required>
                            <option value="user"
                                {{ old('role', 'user') == 'user' ? 'selected' : '' }}>
                                User
                            </option>
                            <option value="admin"
                                {{ old('role') == 'admin' ? 'selected' : '' }}>
                                Administrator
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password"
                               class="form-control"
                               placeholder="Minimal 8 karakter"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password"
                               required>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-add-menu">
                        <i class="bi bi-person-plus me-1"></i>
                        Simpan User
                    </button>

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</section>
@endsection
