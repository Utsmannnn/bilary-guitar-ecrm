<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel CRM Admin — Bilary Guitar')</title>
    <link rel="stylesheet" href="{{ asset('css/bilary.css') }}">
</head>
<body class="admin-page @yield('body-class')">
<header class="navbar">
    <div class="container nav-inner">
        <a href="{{ route('admin.dashboard') }}" class="brand">Bilary <span>CRM Panel</span></a>
        <button class="admin-menu-toggle" type="button" aria-controls="admin-sidebar" aria-expanded="false">
            Menu CRM <span aria-hidden="true">☰</span>
        </button>
        <nav class="nav-links" aria-label="Navigasi akun admin">
            <span class="muted admin-user-label">{{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})</span>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline">Lihat Website</a>
            <form action="{{ route('logout') }}" method="POST" class="nav-inline-form">
                @csrf
                <button type="submit" class="btn btn-sm btn-light">Keluar</button>
            </form>
        </nav>
    </div>
</header>

<main class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan validasi:</strong>
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar">
            <h4>Menu CRM</h4>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard CRM</a>
            <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">Data Pelanggan &amp; Zoho</a>
            @if(auth()->user()->role === 'admin')
                <h4 class="admin-nav-heading">Operasional Admin</h4>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Kelola Produk &amp; Stok</a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Verifikasi Pesanan</a>
                <a href="{{ route('admin.vouchers.index') }}" class="{{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}">Kelola Voucher</a>
                <a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">Moderasi Testimoni</a>
                <a href="{{ route('admin.complaints.index') }}" class="{{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}">Tiket Pengaduan</a>
                <a href="{{ route('admin.chat.index') }}" class="{{ request()->routeIs('admin.chat.*') ? 'active' : '' }}">Kotak Live Chat</a>
                <a href="{{ route('admin.emails.index') }}" class="{{ request()->routeIs('admin.emails.*') ? 'active' : '' }}">Log Notifikasi Email</a>
            @else
                <p class="admin-owner-note">Mode Owner: akses fokus pada pemantauan dashboard CRM dan laporan pelanggan.</p>
            @endif
        </aside>

        <section class="admin-content">
            @yield('content')
        </section>
    </div>
</main>
<script>
(() => {
    const menuButton = document.querySelector('.admin-menu-toggle');
    const sidebar = document.querySelector('.admin-sidebar');

    if (!menuButton || !sidebar) {
        return;
    }

    const closeMenu = () => {
        menuButton.setAttribute('aria-expanded', 'false');
        sidebar.classList.remove('is-open');
    };

    menuButton.addEventListener('click', () => {
        const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!isExpanded));
        sidebar.classList.toggle('is-open', !isExpanded);
    });

    sidebar.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
            menuButton.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 760) {
            closeMenu();
        }
    });
})();
</script>
</body>
</html>
