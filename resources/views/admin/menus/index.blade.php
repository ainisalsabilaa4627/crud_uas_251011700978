@extends('layouts.admin')

@section('title', 'Kelola Menu | SINGGAH')

@section('content')
<section class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: var(--primary);">
                Kelola Data Menu
            </h2>
            <p class="text-muted mb-0">
                Manajemen menu restoran SINGGAH
            </p>
        </div>
            
        <div class="d-flex gap-2">
            <a href="{{ route('admin.menus.export-pdf', request()->query()) }}"
            class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Export PDF
            </a>
            <a href="{{ route('admin.menus.create') }}" class="btn btn-add-menu">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Menu
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.menus.index') }}"
                method="GET"
                id="menuFilterForm"
                class="row g-2 align-items-center mb-4">

                <div class="col-md-4">
                    <input type="text"
                        name="search"
                        id="menuSearch"
                        class="form-control"
                        placeholder="Cari nama menu..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="kategori"
                            id="filterKategori"
                            class="form-select">
                        <option value="">Semua Kategori</option>

                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori }}"
                                {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="status"
                            id="filterStatus"
                            class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Tersedia"
                            {{ request('status') == 'Tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="Habis"
                            {{ request('status') == 'Habis' ? 'selected' : '' }}>
                            Habis
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-add-menu btn-filter">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.menus.index') }}"
                    class="btn btn-secondary btn-filter">
                        Reset
                    </a>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light" center>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Level Pedas</th>
                            <th>Level Manis</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($menus as $menu)
                            <tr>
                                <td>{{ $loop->iteration + ($menus->currentPage() - 1) * $menus->perPage() }}</td>

                                <td>
                                    @if ($menu->gambar)
                                        <img src="{{ asset('storage/' . $menu->gambar) }}"
                                            width="65"
                                            height="55"
                                            style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>{{ $menu->nama_menu }}</td>
                                <td>{{ $menu->kategori }}</td>
                                <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                <td>{{ $menu->level_pedas }}</td>
                                <td>{{ $menu->level_manis }}</td>
                                <td>{{ $menu->status }}</td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.menus.edit', $menu->id) }}"
                                        class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.menus.destroy', $menu->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    Belum ada data menu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $menus->links('pagination::bootstrap-5') }}

        </div>
    </div>

</section>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('menuFilterForm');
    const search = document.getElementById('menuSearch');
    const kategori = document.getElementById('filterKategori');
    const status = document.getElementById('filterStatus');

    let timer;

    // Live Search: jeda 400 milidetik setelah mengetik
    search.addEventListener('input', function () {
        clearTimeout(timer);

        timer = setTimeout(function () {
            form.requestSubmit();
        }, 400);
    });

    // Filter kategori langsung berjalan
    kategori.addEventListener('change', function () {
        form.requestSubmit();
    });

    // Filter status langsung berjalan
    status.addEventListener('change', function () {
        form.requestSubmit();
    });

});
</script>
@endpush

@endsection