<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel CRM Admin — Bilary Guitar')</title>
    <link rel="stylesheet" href="{{ asset('css/bilary.css') }}">
</head>
<body>
<header class="navbar">
    <div class="container nav-inner">
        <a href="{{ route('admin.dashboard') }}" class="brand">Bilary <span>CRM Panel</span></a>
        <nav class="nav-links">
            <span class="muted" style="color:#f2e9df;">{{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})</span>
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
        <aside class="admin-sidebar">
            <h4>Menu CRM</h4>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard CRM</a>
            <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">Data Pelanggan &amp; Zoho</a>
            @if(auth()->user()->role === 'admin')
                <h4 style="margin-top:1rem;">Operasional Admin</h4>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Kelola Produk &amp; Stok</a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Verifikasi Pesanan</a>
                <a href="{{ route('admin.vouchers.index') }}" class="{{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}">Kelola Voucher</a>
                <a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">Moderasi Testimoni</a>
                <a href="{{ route('admin.complaints.index') }}" class="{{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}">Tiket Pengaduan</a>
                <a href="{{ route('admin.chat.index') }}" class="{{ request()->routeIs('admin.chat.*') ? 'active' : '' }}">Kotak Live Chat</a>
                <a href="{{ route('admin.emails.index') }}" class="{{ request()->routeIs('admin.emails.*') ? 'active' : '' }}">Log Notifikasi Email</a>
            @else
                <p style="font-size:.78rem; color:#d8cbbe; margin-top:1rem;">Mode Owner: akses fokus pada pemantauan dashboard CRM dan laporan pelanggan.</p>
            @endif
        </aside>

        <section>
            @yield('content')
        </section>
    </div>
</main>
</body>
</html>
