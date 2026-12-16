@extends('layouts.app')

@section('title', 'Our Menu | SINGGAH')

@section('content')

<section class="singgah-menu-section menu-page">
    <div class="container">

        {{-- HEADER --}}
        <div class="text-center mb-5">
            <span class="section-label">DISCOVER OUR MENU</span>
            <h1 class="section-title">Our Menu</h1>
            <p class="section-description">
                Temukan menu favoritmu dan nikmati momen terbaik bersama SINGGAH.
            </p>
        </div>

        {{-- SEARCH --}}
        <div class="menu-search-wrapper">
            <form action="{{ route('menu') }}" method="GET" class="menu-search-form">
                <div class="menu-search-box">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari makanan atau minuman favoritmu..."
                        value="{{ request('search') }}"
                    >

                    <button type="submit">
                        Cari
                    </button>
                </div>
            </form>
        </div>

        {{-- CATEGORY FILTER --}}
        <div class="menu-filter-wrapper text-center mb-5">

            <button class="menu-filter-btn active" data-filter="all">
                Semua
            </button>

            @foreach ($kategoris as $kategori)
                <button
                    class="menu-filter-btn"
                    data-filter="{{ Str::slug($kategori) }}"
                >
                    {{ $kategori }}
                </button>
            @endforeach

        </div>

        {{-- MENU LIST --}}
        <div class="row g-4" id="menuList">

            @forelse ($menus as $menu)

                <div
                    class="col-md-6 col-lg-3 menu-filter-item"
                    data-category="{{ Str::slug($menu->kategori) }}"
                >
                    <div class="menu-card h-100">

                        <div class="menu-card-image">
                            <img
                                src="{{ asset('storage/' . $menu->gambar) }}"
                                alt="{{ $menu->nama_menu }}"
                            >

                            @if ($menu->is_best_seller)
                                <span class="best-seller-badge">
                                    <i class="bi bi-star-fill"></i>
                                    Best Seller
                                </span>
                            @endif
                        </div>

                        <div class="menu-card-body">

                            <span class="menu-category">
                                {{ $menu->kategori }}
                            </span>

                            <h5>{{ $menu->nama_menu }}</h5>

                            <p>{{ $menu->deskripsi }}</p>

                            <div class="menu-card-price">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </div>

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <i class="bi bi-search fs-1 text-muted"></i>

                    <h5 class="mt-3">Menu Tidak Ditemukan</h5>

                    <p class="text-muted">
                        Coba gunakan kata kunci pencarian yang lain.
                    </p>

                    <a href="{{ route('menu') }}" class="btn btn-outline-success">
                        Lihat Semua Menu
                    </a>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if ($menus->hasPages())
            <div class="menu-pagination-wrapper">
                {{ $menus->links('pagination::bootstrap-5') }}
            </div>
        @endif

        {{-- TOTAL MENU --}}
        @if ($menus->total() > 0)
            <div class="menu-total-info">
                Menampilkan {{ $menus->firstItem() }}–{{ $menus->lastItem() }}
                dari {{ $menus->total() }} menu
            </div>
        @endif

    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = document.querySelectorAll('.menu-filter-btn');
    const menuItems = document.querySelectorAll('.menu-filter-item');

    filterButtons.forEach(button => {

        button.addEventListener('click', function () {

            filterButtons.forEach(btn => btn.classList.remove('active'));

            this.classList.add('active');

            const filter = this.dataset.filter;

            menuItems.forEach(item => {

                if (
                    filter === 'all' ||
                    item.dataset.category === filter
                ) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }

            });

        });

    });

});
</script>
@endpush
