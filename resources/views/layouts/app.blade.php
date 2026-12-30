<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bilary Guitar — e-CRM Gitar Handmade Lokal')</title>
    <link rel="stylesheet" href="{{ asset('css/bilary.css') }}">
</head>
<body class="@yield('body-class') {{ request()->routeIs('admin.*') ? 'admin-page' : 'storefront-page' }}">
<header class="navbar">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand">Bilary <span>Guitar</span></a>
        <nav class="nav-links" id="site-navigation" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>Katalog</a>
            <a href="{{ route('testimonials.index') }}" @if(request()->routeIs('testimonials.*')) aria-current="page" @endif>Testimoni</a>
            <a href="{{ route('chat.index') }}" @if(request()->routeIs('chat.index')) aria-current="page" @endif>Live Chat</a>
            <a href="{{ route('orders.cart') }}" @if(request()->routeIs('orders.cart')) aria-current="page" @endif>Keranjang ({{ array_sum(array_column(session('cart', []), 'qty')) }})</a>
            @auth
                <a href="{{ route('orders.custom') }}" @if(request()->routeIs('orders.custom')) aria-current="page" @endif>Custom</a>
                <a href="{{ route('profile.index') }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif>Riwayat</a>
                <a href="{{ route('loyalty.index') }}" @if(request()->routeIs('loyalty.*')) aria-current="page" @endif>Poin ({{ auth()->user()->points_balance }})</a>
                <a href="{{ route('complaints.index') }}" @if(request()->routeIs('complaints.*')) aria-current="page" @endif>Pengaduan</a>
                @if(auth()->user()->isAdminOrOwner())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Panel Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="nav-inline-form">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-light">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline" @if(request()->routeIs('login')) aria-current="page" @endif>Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-primary" @if(request()->routeIs('register')) aria-current="page" @endif>Daftar</a>
            @endauth
        </nav>
        <button class="home-menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">
            Menu <span aria-hidden="true">☰</span>
        </button>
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
            <strong>Periksa kembali isian Anda:</strong>
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer>
    <div class="container">
        <div class="grid grid-3">
            <div>
                <h4>Bilary Guitar</h4>
                <p>Kurasi, quality control, dan re-branding gitar handmade karya 3 mitra pengrajin lokal: Gitar Cak Bi, Gitar Mesem Muharrom, dan Gitar Dul.</p>
            </div>
            <div>
                <h4>Workshop &amp; Jam Operasional</h4>
                <p>Kec. Baki, Kab. Sukoharjo (Solo Raya), Jawa Tengah<br>Setiap hari: 11.00–22.00 WIB</p>
            </div>
            <div>
                <h4>Kanal Penjualan Resmi</h4>
                <p>
                    TikTok Shop: @bilaryguitar<br>
                    Shopee: Bilary Guitar Official<br>
                    <a href="{{ route('chat.index') }}">Konsultasi lewat Live Chat</a>
                </p>
            </div>
        </div>
        <div class="footer-bottom">&copy; {{ date('Y') }} Bilary Guitar. Semua hak dilindungi.</div>
    </div>
</footer>

<script>
(() => {
    const menuButton = document.querySelector('.home-menu-toggle');
    const siteNavigation = document.querySelector('.nav-links');

    if (!menuButton || !siteNavigation) {
        return;
    }

    const closeMenu = () => {
        menuButton.setAttribute('aria-expanded', 'false');
        siteNavigation.classList.remove('is-open');
    };

    menuButton.addEventListener('click', () => {
        const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';

        menuButton.setAttribute('aria-expanded', String(!isExpanded));
        siteNavigation.classList.toggle('is-open', !isExpanded);
    });

    siteNavigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            closeMenu();
        }
    });

    document.addEventListener('click', (event) => {
        if (!menuButton.contains(event.target) && !siteNavigation.contains(event.target)) {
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
        if (window.innerWidth > 1050) {
            closeMenu();
        }
    });
})();
</script>
</body>
</html>
