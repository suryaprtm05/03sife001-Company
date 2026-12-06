<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - GlowSkin Official</title>
    <style>
        :root {
            --pink-primary: #0284c7;
            --pink-dark: #0369a1;
            --pink-soft: #f0f9ff;
            --pink-border: #bae6fd;
            --bg-main: #f4f9fd;
            --text-dark: #222222;
            --text-muted: #666666;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR GRADASI PINK */
        .topbar {
            background: linear-gradient(120deg, #38bdf8 0%, #0284c7 100%);
            height: 64px;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 16px rgba(2, 132, 199, 0.18);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .topbar-brand {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-brand span {
            font-family: 'Segoe UI', sans-serif;
            font-size: 0.72rem;
            background: rgba(255, 255, 255, 0.22);
            padding: 3px 10px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar-link {
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            opacity: 0.92;
        }

        .topbar-link:hover {
            opacity: 1;
            text-decoration: underline;
        }

        /* DROPDOWN USER / LOGOUT */
        .admin-dropdown {
            position: relative;
        }

        .admin-dropdown-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.88rem;
            cursor: pointer;
            padding: 7px 14px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s ease;
        }

        .admin-dropdown-btn:hover {
            background: rgba(255, 255, 255, 0.32);
        }

        .admin-dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background-color: #ffffff;
            min-width: 160px;
            box-shadow: 0 10px 28px rgba(2, 132, 199, 0.16);
            border: 1px solid #e0f2fe;
            border-radius: 12px;
            padding: 6px;
            list-style: none;
            z-index: 1050;
        }

        .admin-dropdown-menu.show {
            display: block;
        }

        .logout-btn {
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            padding: 9px 14px;
            color: #d32f2f;
            font-weight: 700;
            cursor: pointer;
            font-size: 0.88rem;
            border-radius: 8px;
        }

        .logout-btn:hover {
            background-color: #f0f9ff;
        }

        /* LAYOUT WRAPPER & SIDEBAR */
        .wrapper {
            display: flex;
            flex: 1;
        }

        .sidebar {
            width: 245px;
            background-color: #ffffff;
            border-right: 1px solid #e0f2fe;
            padding: 24px 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: #075985;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 0 14px 10px;
        }

        .sidebar a {
            color: #444444;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 16px;
            font-size: 0.92rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .sidebar a:hover {
            background-color: var(--pink-soft);
            color: var(--pink-primary);
        }

        .sidebar a.active {
            background: linear-gradient(120deg, #38bdf8 0%, #0284c7 100%);
            color: #ffffff;
            box-shadow: 0 6px 15px rgba(2, 132, 199, 0.22);
        }

        .sidebar-divider {
            height: 1px;
            background-color: #e0f2fe;
            margin: 12px 10px;
        }

        .content {
            flex: 1;
            padding: 32px 36px;
            max-width: 100%;
            overflow-x: hidden;
        }

        /* KOMPONEN UI GLOBAL UNTUK SEMUA HALAMAN ADMIN */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 24px;
        }

        .page-eyebrow {
            color: var(--pink-primary);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .page-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #222222;
        }

        .card-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(2, 132, 199, 0.05);
            overflow-x: auto;
        }

        /* TOMBOL */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 9px;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-pink {
            background: linear-gradient(120deg, #38bdf8 0%, #0284c7 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.22);
        }

        .btn-pink:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.3);
        }

        .btn-pdf {
            background-color: #f0f9ff;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .btn-pdf:hover {
            background-color: #0369a1;
            color: #ffffff;
        }

        .btn-edit {
            background-color: #fff8e1;
            color: #b26a00;
            border: 1px solid #ffe082;
            padding: 6px 12px;
            font-size: 0.82rem;
        }

        .btn-edit:hover {
            background-color: #ffca28;
            color: #000000;
        }

        .btn-delete {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
            padding: 6px 12px;
            font-size: 0.82rem;
        }

        .btn-delete:hover {
            background-color: #e53935;
            color: #ffffff;
        }

        .btn-secondary {
            background-color: #f5f5f5;
            color: #555555;
            border: 1px solid #e0e0e0;
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
        }

        /* TABEL DATA */
        .table-beauty {
            width: 100%;
            border-collapse: collapse;
        }

        .table-beauty th {
            background-color: var(--pink-soft);
            color: #075985;
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 13px 14px;
            text-align: left;
            border-bottom: 2px solid var(--pink-border);
        }

        .table-beauty td {
            padding: 13px 14px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.92rem;
            vertical-align: middle;
        }

        .table-beauty tr:hover td {
            background-color: #f0f9ff;
        }

        .badge-pill {
            display: inline-block;
            background-color: var(--pink-soft);
            color: var(--pink-primary);
            border: 1px solid var(--pink-border);
            padding: 3px 10px;
            border-radius: 14px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        /* FORM INPUT */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #444444;
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.94rem;
            font-family: inherit;
            background-color: #ffffff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--pink-primary);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* NOTIFIKASI / ALERT */
        .alert-box {
            padding: 13px 18px;
            border-radius: 12px;
            margin-bottom: 22px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .admin-footer {
            margin-top: 48px;
            padding-top: 18px;
            border-top: 1px solid #e0f2fe;
            text-align: center;
            color: #888888;
            font-size: 0.88rem;
        }

        .admin-footer span {
            color: var(--pink-primary);
            font-weight: 700;
        }

        @media (max-width: 850px) {
            .wrapper { flex-direction: column; }
            .sidebar { width: 100%; border-right: none; border-bottom: 1px solid #e0f2fe; }
            .form-grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Topbar -->
    <nav class="topbar">
        <a class="topbar-brand" href="{{ route('admin.dashboard') }}">
            GlowSkin <span>Admin Panel</span>
        </a>

        <div class="topbar-right">
            <a href="{{ route('admin.dashboard') }}" class="topbar-link">Dashboard</a>

            <div class="admin-dropdown">
                <button type="button" class="admin-dropdown-btn" id="adminDropdownBtn">
                    {{ Auth::user()->name }} ▾
                </button>
                <ul class="admin-dropdown-menu" id="adminDropdownMenu">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-label">Menu Pengelolaan</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.profile.index') }}" class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">Profil Perusahaan</a>
            <a href="{{ route('admin.skincares.index') }}" class="{{ request()->routeIs('admin.skincares.*') ? 'active' : '' }}">Data Produk</a>
            <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">Data Artikel</a>
            <a href="{{ route('admin.galleries.index') }}" class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">Data Galeri</a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Data Users</a>

            <div class="sidebar-divider"></div>
            <a href="{{ route('home') }}">Lihat Website</a>
        </aside>

        <!-- Main Content -->
        <main class="content">
            @if (session('success'))
                <div class="alert-box alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-box alert-error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert-box alert-error">
                    <ul style="padding-left: 18px; margin: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

            <footer class="admin-footer">
                © 2026 <span>Ahmad Surya Pratama</span> - 251011701082.
            </footer>
        </main>
    </div>

    <script>
        const dropdownBtn = document.getElementById('adminDropdownBtn');
        const dropdownMenu = document.getElementById('adminDropdownMenu');

        dropdownBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('show');
        });

        window.addEventListener('click', function () {
            if (dropdownMenu.classList.contains('show')) {
                dropdownMenu.classList.remove('show');
            }
        });
    </script>
</body>
</html>