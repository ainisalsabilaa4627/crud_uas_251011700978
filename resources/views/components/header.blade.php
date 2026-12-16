<header class="main-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <img
                    src="{{ asset('images/logo-singgah.png') }}"
                    alt="SINGGAH Logo"
                    class="navbar-logo"
                >
            </a>

            <!-- MOBILE TOGGLE -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- NAVIGATION -->
            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-4">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('menu') ? 'active' : '' }}"
                           href="{{ route('menu') }}">
                            Our Menu
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                           href="{{ route('about') }}">
                            About Us
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                           href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>

                </ul>

                <!-- PROFILE DROPDOWN -->
                <div class="dropdown profile-dropdown">

                    <button
                        class="profile-button dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        <span class="profile-icon">
                            <i class="bi bi-person"></i>
                        </span>

                        @auth
                            {{ auth()->user()->name }}
                        @else
                            Profile
                        @endauth
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">

                        @auth
                            <li class="dropdown-header">
                                Halo, {{ auth()->user()->name }}!
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Logout
                                    </button>
                                </form>
                            </li>

                        @else
                            <li class="dropdown-header">
                                Welcome to SINGGAH
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('login') }}">
                                    <i class="bi bi-person me-2"></i>
                                    Login as User
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('admin.login') }}">
                                    <i class="bi bi-shield-lock me-2"></i>
                                    Login as Administrator
                                </a>
                            </li>
                        @endauth

                    </ul>
                </div>

            </div>
        </div>
    </nav>
</header>
