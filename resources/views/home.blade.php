@extends('layouts.app')
@section('title', 'Bilary Guitar — Gitar Handmade Pengrajin Lokal')

@section('content')
<section class="hero">
    <h1>Gitar Handmade Lokal, Terkurasi &amp; Siap Dimainkan</h1>
    <p>Bilary Guitar menghadirkan 5 seri gitar pilihan dari 3 mitra pengrajin lokal (Gitar Cak Bi, Gitar Mesem Muharrom, dan Gitar Dul) lengkap dengan quality control, setup gratis bagi member, serta dukungan layanan purna jual terstruktur.</p>
    <div class="hero-actions">
        <a href="{{ route('products.index') }}" class="btn btn-primary">Jelajahi Katalog Gitar</a>
        @guest
            <a href="{{ route('register') }}" class="btn btn-outline">Daftar Member (+5 Poin &amp; Voucher 20%)</a>
        @else
            <a href="{{ route('orders.custom') }}" class="btn btn-outline">Pesan Gitar Custom</a>
        @endguest
    </div>
</section>

<section class="section">
    <h2 class="section-title">Panduan Singkat Pilih Gitar untuk Pemula</h2>
    <div class="grid grid-3">
        <div class="card">
            <h3>1. Ukuran Ringkas (3/4)</h3>
            <p class="muted">Cocok untuk pelajar atau pemula yang menginginkan bobot ringan dan jangkauan fret nyaman. Pilihan utama: <strong>Bilary Laras</strong>.</p>
        </div>
        <div class="card">
            <h3>2. Senar Nilon vs Steel</h3>
            <p class="muted">Senar nilon terasa lebih lembut di jari untuk belajar dasar (<strong>Bilary Sekar</strong>). Senar steel memberi suara nyaring untuk akustik/panggung (<strong>Alun, Gema, Wening</strong>).</p>
        </div>
        <div class="card">
            <h3>3. Karakter Kayu &amp; Budget</h3>
            <p class="muted">Bahan <strong>sapele</strong> (Gema) menonjolkan nada hangat, sedangkan <strong>cypress</strong> (Wening) memberi proyeksi jernih untuk tampil maupun rekaman.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <span>5 Seri Gitar Bilary Guitar</span>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-light">Lihat Semua Produk &amp; Aksesori</a>
    </div>
    <div class="grid grid-3">
        @forelse($featuredGuitars as $g)
            <div class="card">
                @if($g->photo_url)
                    <img src="{{ $g->photo_url }}" alt="{{ $g->name }}" class="thumb">
                @else
                    <div class="thumb">{{ $g->name }}</div>
                @endif
                <span class="badge badge-{{ $g->stock_status === 'ready_stock' ? 'ready' : $g->stock_status }}">{{ $g->stockLabel() }}</span>
                @if($g->series_line)
                    <span class="badge badge-tier-{{ $g->series_line === 'premium' ? 'maestro' : 'classic' }}">{{ strtoupper($g->series_line) }} LINE</span>
                @endif
                <h3 style="margin-top:.45rem;">{{ $g->name }}</h3>
                <p class="muted">{{ $g->wood_spec }}</p>
                <div class="price">Rp{{ number_format($g->price, 0, ',', '.') }}</div>
                <a href="{{ route('products.show', $g) }}" class="btn btn-sm btn-dark">Detail &amp; Soundcheck</a>
            </div>
        @empty
            <div class="card"><p class="muted">Belum ada data gitar. Jalankan <code>php artisan db:seed</code>.</p></div>
        @endforelse
    </div>
</section>

<section class="section">
    <h2 class="section-title">Promo &amp; Keuntungan Membership</h2>
    <div class="grid grid-3">
        @foreach($activeVouchers as $v)
            <div class="card" style="background:var(--amber-soft); border-color:#f4d3a1;">
                <span class="badge badge-pending">KODE: {{ $v->code }}</span>
                <h3 style="margin-top:.45rem;">{{ $v->title }}</h3>
                <p class="muted">
                    Potongan: {{ $v->discount_type === 'percent' ? $v->discount_value . '%' : 'Rp' . number_format($v->discount_value, 0, ',', '.') }}<br>
                    Target tier: {{ strtoupper($v->target_tier) }}
                </p>
            </div>
        @endforeach
        <div class="card">
            <h3>Program Poin Berlaku Selamanya</h3>
            <p class="muted">
                Daftar member: <strong>+5 poin</strong><br>
                Belanja kelipatan Rp50.000: <strong>+10 poin</strong><br>
                Ulasan disetujui admin: <strong>+5 poin</strong><br>
                Tier: Acoustic (&lt;500) · Classic (500–999) · Maestro (≥1.000)
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <span>Testimoni Pelanggan @if($avgRating)(Rata-rata {{ number_format($avgRating, 1) }} / 5)@endif</span>
        <a href="{{ route('testimonials.index') }}" class="btn btn-sm btn-light">Semua Ulasan</a>
    </div>
    <div class="grid grid-3">
        @forelse($approvedTestimonials as $t)
            <div class="card">
                <div style="color:#d97706; font-weight:700;">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</div>
                <p>{{ $t->comment }}</p>
                <div class="muted">
                    <strong>{{ $t->user->name }}</strong>
                    <span class="badge badge-tier-{{ $t->user->membership_tier }}">{{ $t->user->tierLabel() }}</span>
                </div>
            </div>
        @empty
            <div class="card"><p class="muted">Belum ada ulasan yang disetujui Admin.</p></div>
        @endforelse
    </div>
</section>
@endsection
