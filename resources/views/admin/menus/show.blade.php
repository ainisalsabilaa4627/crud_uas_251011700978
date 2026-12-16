@extends('layouts.admin')

@section('title', 'Detail Menu | SINGGAH')

@section('content')
<section class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold" style="color: var(--primary);">
            Detail Menu
        </h2>
        <p class="text-muted">
            Informasi lengkap menu restoran SINGGAH.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="row">

                <div class="col-md-4 mb-4 text-center">
                    @if ($menu->gambar)
                        <img src="{{ asset('storage/' . $menu->gambar) }}"
                             alt="{{ $menu->nama_menu }}"
                             class="img-fluid rounded"
                             style="max-height: 280px; object-fit: cover;">
                    @else
                        <p class="text-muted">Tidak ada gambar.</p>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3 class="fw-bold mb-3">{{ $menu->nama_menu }}</h3>

                    <table class="table">
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $menu->kategori }}</td>
                        </tr>
                        <tr>
                            <th>Harga</th>
                            <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Level Pedas</th>
                            <td>{{ $menu->level_pedas }}</td>
                        </tr>
                        <tr>
                            <th>Level Manis</th>
                            <td>{{ $menu->level_manis }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ $menu->status }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $menu->deskripsi }}</td>
                        </tr>
                    </table>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('admin.menus.edit', $menu->id) }}"
                           class="btn btn-warning">
                            Edit Menu
                        </a>

                        <a href="{{ route('admin.menus.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</section>
@endsection
