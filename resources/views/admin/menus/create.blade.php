@extends('layouts.admin')

@section('title', 'Tambah Menu | SINGGAH')

@section('content')
<section class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold" style="color: var(--primary);">
            Tambah Menu Baru
        </h2>
        <p class="text-muted">
            Lengkapi informasi menu restoran SINGGAH.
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

            <form action="{{ route('admin.menus.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Menu</label>
                        <input type="text"
                               name="nama_menu"
                               class="form-control"
                               value="{{ old('nama_menu') }}"
                               placeholder="Contoh: Signature Coffee"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <input type="text"
                               name="kategori"
                               class="form-control"
                               value="{{ old('kategori') }}"
                               placeholder="Contoh: Coffee"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number"
                               name="harga"
                               class="form-control"
                               value="{{ old('harga') }}"
                               min="0"
                               placeholder="Contoh: 25000"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Level Pedas</label>
                        <select name="level_pedas" class="form-select" required>
                            <option value="">Pilih Level Pedas</option>
                            @foreach (['Tidak Pedas', 'Level 1', 'Level 2', 'Level 3', 'Level 4', 'Level 5'] as $level)
                                <option value="{{ $level }}"
                                    {{ old('level_pedas') == $level ? 'selected' : '' }}>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Level Manis</label>

                        <select name="level_manis" class="form-select" required>
                            <option value="">Pilih Level Manis</option>

                            @foreach ([
                                'Tidak Manis',
                                'Level 1',
                                'Level 2',
                                'Level 3',
                                'Level 4',
                                'Level 5'
                            ] as $level)
                                <option value="{{ $level }}"
                                    {{ old('level_manis', 'Tidak Manis') == $level ? 'selected' : '' }}>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Status Menu</label>
                        <select name="status" class="form-select" required>
                            <option value="Tersedia"
                                {{ old('status', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>
                                Tersedia
                            </option>
                            <option value="Habis"
                                {{ old('status') == 'Habis' ? 'selected' : '' }}>
                                Habis
                            </option>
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
                                @checked(old('is_best_seller'))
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
                        <input type="file"
                               name="gambar"
                               class="form-control"
                               accept="image/png,image/jpeg,image/webp"
                               required>
                        <small class="text-muted">Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                    </div>

                    <div class="col-12 mb-4">
                        <label class="form-label fw-semibold">Deskripsi Menu</label>
                        <textarea name="deskripsi"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Tuliskan deskripsi menu..."
                                  required>{{ old('deskripsi') }}</textarea>
                    </div>

                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save me-1"></i>
                        Simpan Menu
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