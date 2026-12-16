@extends('layouts.app')

@section('title', 'SINGGAH — A Little Pause, A Better Day')

@section('content')

{{-- HERO SECTION --}}
<section class="singgah-hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="hero-label">
                    COFFEE • BITES • CONVERSATION
                </span>

                <h1 class="hero-title">
                    A Little Pause,<br>
                    <span>A Better Day.</span>
                </h1>

                <p class="hero-description">
                    Take a break from your busy day.
                    Enjoy good coffee, delicious bites,
                    and meaningful conversations at SINGGAH.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('menu') }}" class="btn-singgah-primary">
                        Explore Our Menu
                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="{{ route('about') }}" class="btn-singgah-secondary">
                        Discover SINGGAH
                    </a>
                </div>

                <div class="hero-note">
                    <i class="bi bi-heart-fill"></i>
                    Made for your little moments.
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-wrapper">
                    <img
                        src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1000"
                        alt="Coffee shop SINGGAH"
                        class="hero-image"
                    >

                    <div class="hero-image-caption">
                        <span>YOUR DAILY ESCAPE</span>
                        <strong>Stay a little longer.</strong>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- BRAND INTRO --}}
<section class="singgah-intro" id="about">
    <div class="container text-center">

        <span class="section-label">WELCOME TO SINGGAH</span>

        <h2 class="section-title">
            More than just a place<br>
            <span>to grab a coffee.</span>
        </h2>

        <p class="intro-description">
            SINGGAH adalah tempat untuk berhenti sejenak,
            menikmati hal sederhana, dan menciptakan
            cerita di setiap kunjungan.
        </p>

        <div class="intro-divider"></div>

        <div class="row g-4 mt-4">

            <div class="col-md-4">
                <div class="intro-feature">
                    <i class="bi bi-cup-hot"></i>
                    <h5>Good Coffee</h5>
                    <p>Temani harimu dengan pilihan minuman favorit.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="intro-feature">
                    <i class="bi bi-egg-fried"></i>
                    <h5>Delicious Bites</h5>
                    <p>Nikmati berbagai pilihan makanan yang menggugah selera.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="intro-feature">
                    <i class="bi bi-chat-heart"></i>
                    <h5>Good Moments</h5>
                    <p>Tempat untuk berbagi cerita dan menikmati waktu.</p>
                </div>
            </div>

        </div>

        <a href="{{ route('about') }}" class="btn-singgah-secondary mt-4">
            Discover Our Story
            <i class="bi bi-arrow-right"></i>
        </a>

    </div>
</section>


{{-- BEST SELLER SECTION --}}
<section class="singgah-menu-section" id="best-seller">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">OUR FAVORITES</span>
            <h2 class="section-title">Best Seller</h2>
            <p class="section-description">
                Pilihan favorit yang paling pas untuk menemani waktu singgahmu.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            @forelse ($bestSellers as $menu)
                <div class="col-md-6 col-lg-3">
                    <div class="menu-card h-100">

                        <div class="menu-card-image">
                            <img
                                src="{{ asset('storage/' . $menu->gambar) }}"
                                alt="{{ $menu->nama_menu }}"
                            >

                            <span class="best-seller-badge">
                                <i class="bi bi-star-fill"></i>
                                Best Seller
                            </span>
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
                <div class="col-12 text-center">
                    <p>Belum ada menu Best Seller pilihan kami.</p>
                </div>
            @endforelse

        </div>

        <div class="text-center mt-5">
            <a href="{{ route('menu') }}" class="btn-explore-menu">
                Explore All Menu
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </div>
</section>

@endsection
