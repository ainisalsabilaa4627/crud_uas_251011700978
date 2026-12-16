<footer class="main-footer" id="contact">

    <div class="container">

        <div class="row gy-5">

            <!-- BRAND -->
            <div class="col-lg-4 col-md-6">

                <img
                    src="{{ asset('images/logo-singgah.png') }}"
                    alt="SINGGAH Logo"
                    class="footer-logo mb-3"
                >

                <p class="footer-description">
                    A little place to slow down, enjoy good food,
                    and create meaningful moments.
                </p>

                <p class="footer-tagline">
                    Coffee • Bites • Conversation
                </p>

            </div>

            <!-- NAVIGATION -->
            <div class="col-lg-2 col-md-6">

                <h6 class="footer-heading">Explore</h6>

                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('home') }}#menu">Our Menu</a></li>
                    <li><a href="{{ route('home') }}#about">About Us</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>

            </div>

            <!-- INFORMATION -->
            <div class="col-lg-3 col-md-6">

                <h6 class="footer-heading">Information</h6>

                <ul class="footer-links">
                    <li><a href="#contact">Our Location</a></li>
                    <li><a href="#contact">Opening Hours</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                </ul>

            </div>

            <!-- SOCIAL MEDIA -->
            <div class="col-lg-3 col-md-6">

                <h6 class="footer-heading">Stay Connected</h6>

                <p class="footer-description">
                    Follow our journey and discover
                    more moments with SINGGAH.
                </p>

                <div class="footer-socials">

                    <a href="#" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="#" aria-label="TikTok">
                        <i class="bi bi-tiktok"></i>
                    </a>

                    <a href="#" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>

                </div>

            </div>

        </div>

        <div class="footer-bottom">

            <p>
                © {{ date('Y') }} SINGGAH.
                All Rights Reserved.
            </p>

            <p>Made with love, served with warmth.</p>

        </div>

    </div>

</footer>
