@extends('layouts.admin')

@section('title', 'Edit Menu | SINGGAH')

@section('content')
<section class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold" style="color: var(--primary);">
            Edit Menu
        </h2>
        <p class="text-muted">
            Perbarui informasi menu restoran SINGGAH.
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

            <form action="{{ route('admin.menus.update', $menu->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Menu</label>
                        <input type="text" name="nama_menu"
                               class="form-control"
                               value="{{ old('nama_menu', $menu->nama_menu) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <input type="text" name="kategori"
                               class="form-control"
                               value="{{ old('kategori', $menu->kategori) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga"
                               class="form-control"
                               value="{{ old('harga', $menu->harga) }}"
                               min="0" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Level Pedas</label>
                        <select name="level_pedas" class="form-select" required>
                            @foreach (['Tidak Pedas', 'Level 1', 'Level 2', 'Level 3', 'Level 4', 'Level 5'] as $level)
                                <option value="{{ $level }}"
                                    {{ old('level_pedas', $menu->level_pedas) == $level ? 'selected' : '' }}>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Level Manis</label>
                        <select name="level_manis" class="form-select" required>
                            @foreach (['Tidak Manis', 'Level 1', 'Level 2', 'Level 3', 'Level 4', 'Level 5'] as $level)
                                <option value="{{ $level }}"
                                    {{ old('level_manis', $menu->level_manis) == $level ? 'selected' : '' }}>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Status Menu</label>
                        <select name="status" class="form-select" required>
                            @foreach (['Tersedia', 'Habis'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('status', $menu->status) == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <div class="form-check form-switch mt-2">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="is_best_seller"
                                id="is_best_seller"
                                value="1"
                                @checked(old('is_best_seller', $menu->is_best_seller))
                            >
                            <label class="form-check-label" for="is_best_seller">
                                Tandai sebagai Best Seller
                            </label>
                        </div>
                        <small class="text-muted">
                            Menu yang ditandai akan ditampilkan di halaman Home.
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Gambar Menu</label>
                        <input type="file" name="gambar"
                               class="form-control"
                               accept="image/png,image/jpeg,image/webp">

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti gambar.
                        </small>

                        @if ($menu->gambar)
                            <div class="mt-3">
                                <img src="{{ asset('storage/' . $menu->gambar) }}"
                                     width="120"
                                     style="border-radius: 8px; object-fit: cover;">
                            </div>
                        @endif
                    </div>

                    <div class="col-12 mb-4">
                        <label class="form-label fw-semibold">Deskripsi Menu</label>
                        <textarea name="deskripsi"
                                  class="form-control"
                                  rows="4"
                                  required>{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                    </div>

                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.menus.index') }}"
                       class="btn btn-secondary px-4">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

</section>
@endsection
