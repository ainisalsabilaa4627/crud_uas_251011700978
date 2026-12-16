@extends('layouts.app')

@section('title', 'About Us | SINGGAH')

@section('content')

<section class="about-page">

    <!-- HERO ABOUT -->
    <div class="about-hero">
        <div class="container text-center">
            <span class="section-label">GET TO KNOW US</span>
            <h1>More Than Just<br>A Place to Coffee.</h1>
            <p>
                A little space to pause, enjoy good things,
                and create meaningful moments.
            </p>
        </div>
    </div>

    <!-- BRAND STORY -->
    <div class="container about-story">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <img
                    src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=900"
                    alt="Suasana coffee shop"
                    class="about-story-image"
                >
            </div>

            <div class="col-lg-6">
                <span class="section-label">OUR STORY</span>
                <h2>A Place to Slow Down.</h2>

                <p>
                    SINGGAH hadir sebagai ruang sederhana untuk
                    menikmati secangkir kopi, makanan favorit,
                    dan waktu yang berharga.
                </p>

                <p>
                    Kami percaya bahwa momen kecil bisa menjadi
                    bagian terbaik dari hari. Karena itu, SINGGAH
                    ingin menjadi tempat yang nyaman untuk beristirahat
                    sejenak dari kesibukan.
                </p>
            </div>

        </div>
    </div>

    <!-- OUR PHILOSOPHY -->
    <div class="about-philosophy">
        <div class="container text-center">
            <span class="section-label">OUR PHILOSOPHY</span>
            <h2>Good Coffee, Better Days.</h2>

            <p>
                Bukan hanya tentang apa yang kamu nikmati,
                tetapi juga tentang bagaimana kamu menikmati
                setiap momennya.
            </p>

            <div class="row g-4 mt-4">

                <div class="col-md-4">
                    <div class="about-value-card">
                        <i class="bi bi-cup-hot"></i>
                        <h5>Good Quality</h5>
                        <p>
                            Menghadirkan pilihan makanan dan minuman
                            untuk menemani harimu.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="about-value-card">
                        <i class="bi bi-heart"></i>
                        <h5>Warm Moments</h5>
                        <p>
                            Menciptakan suasana nyaman untuk setiap
                            momen bersama orang tersayang.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="about-value-card">
                        <i class="bi bi-stars"></i>
                        <h5>Simple Happiness</h5>
                        <p>
                            Menemukan kebahagiaan dari hal-hal
                            sederhana dalam keseharian.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

</section>

@endsection
