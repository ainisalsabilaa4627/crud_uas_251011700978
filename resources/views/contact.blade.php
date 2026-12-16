@extends('layouts.app')

@section('title', 'Contact | SINGGAH')

@section('content')

<section class="contact-page">

    <!-- CONTACT HERO -->
    <div class="contact-hero">
        <div class="container text-center">
            <span class="section-label">GET IN TOUCH</span>
            <h1>We'd Love to<br>Hear From You.</h1>
            <p>
                Have a question or just want to say hello?
                We'd be happy to hear from you.
            </p>
        </div>
    </div>

    <!-- CONTACT INFORMATION -->
    <div class="container contact-content">
        <div class="text-center mb-5">
            <span class="section-label">CONTACT INFORMATION</span>
            <h2>Let's Stay Connected</h2>
            <p>Temukan informasi dan hubungi SINGGAH melalui kontak berikut.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="contact-card">
                    <i class="bi bi-geo-alt"></i>
                    <h5>Our Location</h5>
                    <p>
                        Kunjungi outlet SINGGAH dan nikmati
                        suasana nyaman bersama kami.
                    </p>
                    <span>Alamat outlet segera diperbarui.</span>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <i class="bi bi-clock"></i>
                    <h5>Opening Hours</h5>
                    <p>
                        Kami siap menemani waktu singgahmu
                        setiap hari.
                    </p>
                    <span>Jam operasional segera diperbarui.</span>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <i class="bi bi-chat-dots"></i>
                    <h5>Stay Connected</h5>
                    <p>
                        Ikuti media sosial kami untuk mendapatkan
                        informasi dan update terbaru.
                    </p>
                    <a href="#" class="contact-social-link">
                        Follow Our Social Media
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- CONTACT CLOSING -->
    <div class="contact-closing text-center">
        <div class="container">
            <h2>See You at SINGGAH.</h2>
            <p>A little pause, a better day.</p>
            <a href="{{ route('menu') }}" class="btn-explore-menu">
                Explore Our Menu
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

</section>

@endsection
