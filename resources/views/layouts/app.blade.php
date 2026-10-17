<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowSkin Beauty - Company Profile</title>
    <!-- Asset CSS Lokal Offline -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body style="display: flex; flex-direction: column; min-height: 100vh;">

    <!-- Navbar 4 Menu -->
    <nav class="navbar bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">✨ GlowSkin Official</a>
            <ul class="navbar-nav">
                <li><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a></li>
                <li><a class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}" href="{{ route('products') }}">Produk Skincare</a></li>
                <li><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5" style="flex-grow: 1;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <p style="font-size: 0.875rem;" class="m-0">&copy; 2026 GlowSkin Official. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Asset JS Lokal Offline -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>