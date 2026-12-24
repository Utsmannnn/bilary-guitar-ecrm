<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bilary Guitar — e-CRM Gitar Handmade Lokal')</title>
    <link rel="stylesheet" href="{{ asset('css/bilary.css') }}">
</head>
<body>
<header class="navbar">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand">Bilary <span>Guitar</span></a>
        <nav class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('products.index') }}">Katalog</a>
            <a href="{{ route('testimonials.index') }}">Testimoni</a>
            <a href="{{ route('chat.index') }}">Live Chat</a>
            <a href="{{ route('orders.cart') }}">Keranjang ({{ array_sum(array_column(session('cart', []), 'qty')) }})</a>
            @auth
                <a href="{{ route('orders.custom') }}">Custom</a>
                <a href="{{ route('profile.index') }}">Riwayat</a>
                <a href="{{ route('loyalty.index') }}">Poin ({{ auth()->user()->points_balance }})</a>
                <a href="{{ route('complaints.index') }}">Pengaduan</a>
                @if(auth()->user()->isAdminOrOwner())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline">Panel Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="nav-inline-form">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-light">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Daftar (+5 Poin)</a>
            @endauth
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
        <div class="footer-bottom">
            &copy; {{ date('Y') }} Bilary Guitar · Proyek e-CRM Catalyst Team (Kelas 12D, Sistem Informasi UMBY)
        </div>
    </div>
</footer>
</body>
</html>
