<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->company_name ?? 'GlowSkin Official' }} - Skincare & Beauty</title>
    <style>
        :root {
            --pink-primary: #0284c7;
            --pink-dark: #0369a1;
            --pink-soft: #f0f9ff;
            --pink-gradient: linear-gradient(135deg, #38bdf8 0%, #0ea5e9 45%, #ffc3a0 100%);
            --text-dark: #222222;
            --text-muted: #666666;
            --bg-body: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar Putih Bersih Ala Cosmetopia */
        .navbar-beauty {
            background-color: #ffffff;
            padding: 20px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f5f5f5;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand-logo {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--pink-primary);
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-menu {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #444444;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.2s ease;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: var(--pink-primary);
        }

        .nav-menu a.btn-admin-nav {
            background-color: var(--pink-soft);
            color: var(--pink-primary);
            padding: 8px 16px;
            border-radius: 20px;
            border: 1px solid #bae6fd;
        }

        .nav-menu a.btn-admin-nav:hover {
            background-color: var(--pink-primary);
            color: #ffffff;
        }

        /* Container Konten */
        .main-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            flex: 1;
        }

        /* Tombol Pink Utama */
        .btn-pink {
            display: inline-block;
            background-color: var(--pink-primary);
            color: #ffffff;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            cursor: pointer;
            transition: background 0.25s ease, transform 0.2s ease;
        }

        .btn-pink:hover {
            background-color: var(--pink-dark);
            transform: translateY(-2px);
        }

        /* Footer */
        .footer-beauty {
            background-color: #f8fafc;
            border-top: 1px solid #e0f2fe;
            text-align: center;
            padding: 28px 20px;
            margin-top: 60px;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .footer-beauty span {
            color: var(--pink-primary);
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .navbar-beauty {
                flex-direction: column;
                gap: 15px;
                padding: 16px 4%;
            }
            .nav-menu {
                flex-wrap: wrap;
                justify-content: center;
                gap: 14px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar-beauty">
        <a href="{{ route('home') }}" class="brand-logo">
            {{ $profile->company_name ?? 'GlowSkin' }}
        </a>

        <ul class="nav-menu">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ route('products') }}" class="{{ request()->routeIs('products*') ? 'active' : '' }}">Produk Skincare</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a></li>
            <li><a href="{{ url('/#galeri') }}">Galeri</a></li>
            <li><a href="{{ route('login') }}" class="btn-admin-nav">Admin</a></li>
        </ul>
    </nav>

    <!-- Konten Halaman -->
    <main class="main-container">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-beauty">
        © 2026 <span>{{ $profile->company_name ?? 'GlowSkin Official' }}</span>. All Rights Reserved.
    </footer>

</body>
</html>