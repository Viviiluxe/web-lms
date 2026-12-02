
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | WebDev LMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-layout">

    <aside class="admin-sidebar">
        <div class="admin-brand">
    <div class="brand-icon">&lt;/&gt;</div>
    <div>
        <h2>WebDev LMS</h2>
        <span>Administrator</span>
    </div>
</div>

        <div class="sidebar-label">MENU UTAMA</div>

        <nav class="admin-nav">

            {{-- DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">▦</span>
                <span>Dashboard</span>
            </a>

            {{-- DATA MAHASISWA --}}
            <a href="{{ route('admin.mahasiswa') }}"
               class="{{ request()->routeIs('admin.mahasiswa*') ? 'active' : '' }}">
                <span class="nav-icon">♙</span>
                <span>Data Mahasiswa</span>
            </a>

            {{-- REKAP PENELITIAN --}}
            <a href="{{ route('admin.rekap') }}"
               class="{{ request()->routeIs('admin.rekap*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span>
                <span>Rekap Penelitian</span>
            </a>

        </nav>

        <div class="sidebar-bottom">
            <div class="admin-profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Administrator</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <span class="topbar-label">WEBDEV LMS / ADMIN</span>
                <h1>@yield('page-heading', 'Dashboard')</h1>
            </div>

            <div class="topbar-right">
                <span class="admin-status">
                    <span></span> Administrator
                </span>
            </div>
        </header>

        <section class="admin-content">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>
