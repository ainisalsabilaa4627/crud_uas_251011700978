<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard | SINGGAH')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>

<body>

    <header class="admin-topbar">
        <div class="admin-brand">
            <img src="{{ asset('images/logo-singgah-cream.png') }}" alt="SINGGAH">
        </div>

        <div class="dropdown">
            <button class="btn text-white dropdown-toggle admin-profile-btn"
                    type="button"
                    data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-1"></i>
                <span>{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <aside class="admin-sidebar">

        <div class="sidebar-title">Main Menu</div>

        <a href="{{ route('admin.menus.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span>Data Menu</span>
        </a>

        <a href="{{ route('admin.users.index') }}"
        class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Data User</span>
        </a>

        <a href="{{ route('home') }}" class="sidebar-link">
            <i class="bi bi-house"></i>
            <span>Website SINGGAH</span>
        </a>

        <div class="sidebar-title mt-4">Account</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-link w-100 border-0 text-start"
                    style="background: transparent;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>

    </aside>

    <main class="admin-main">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
