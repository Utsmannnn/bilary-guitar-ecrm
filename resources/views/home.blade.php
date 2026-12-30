@extends('layouts.app')
@section('title', 'Bilary Guitar — Gitar Handmade Lokal, Siap Dimainkan')
@section('body-class', 'home-page')

@section('content')
<section class="home-hero" aria-labelledby="home-hero-title">
    <div class="home-hero-copy">
        <p class="home-eyebrow"><span class="eyebrow-mark" aria-hidden="true"></span> GITAR HANDMADE · KURASI LOKAL</p>
        <h1 id="home-hero-title">Temukan nada.<br><span>Mulai ceritamu.</span></h1>
        <p class="home-hero-lede">Gitar pilihan karya pengrajin lokal, dikurasi dengan teliti dan disiapkan agar nyaman dimainkan sejak hari pertama.</p>
        <div class="home-hero-actions">
            <a href="{{ route('products.index') }}" class="home-button home-button-dark">Jelajahi koleksi <span aria-hidden="true">↗</span></a>
            @guest
                <a href="{{ route('register') }}" class="home-button home-button-light">Kenali Bilary</a>
            @else
                <a href="{{ route('orders.custom') }}" class="home-button home-button-light">Buat gitar custom</a>
            @endguest
        </div>
        <div class="home-hero-note"><span aria-hidden="true">✳</span> Pilihan lokal, siap mengiringi langkah pertamamu.</div>
    </div>

    <div class="home-hero-art">
        <img
            class="home-hero-photo"
            src="{{ asset('images/hero-acoustic-guitar.jpg') }}"
            alt="Foto detail gitar akustik kayu dengan pencahayaan hangat"
            width="1800"
            height="2700"
            fetchpriority="high"
            decoding="async"
        >
        <span class="hero-art-index">B · 01</span>
        <span class="hero-art-caption">Dibuat untuk dimainkan.</span>
        <span class="hero-art-spark hero-art-spark-one" aria-hidden="true"></span>
        <span class="hero-art-spark hero-art-spark-two" aria-hidden="true"></span>
        <a class="hero-photo-credit" href="https://unsplash.com/photos/brown-acoustic-guitar-on-brown-wooden-floor-4cJTiLAL6M4" target="_blank" rel="noopener noreferrer">Foto: Isa Bauptista / Unsplash</a>
        <div class="hero-product-tag">
            <span class="hero-product-label">KARYA PENGRAJIN LOKAL</span>
            <strong>Gitar handmade</strong>
            <span>Dikurasi untuk dimainkan</span>
        </div>
    </div>
</section>

<section class="home-service-strip" aria-label="Keunggulan Bilary Guitar">
    <article class="home-service-item"><span class="service-icon" aria-hidden="true">✳</span><div><strong>Dikurasi dengan teliti</strong><span>Quality control tiap gitar</span></div></article>
    <article class="home-service-item"><span class="service-icon" aria-hidden="true">⌁</span><div><strong>Siap untuk dimainkan</strong><span>Setup gratis bagi member</span></div></article>
    <article class="home-service-item"><span class="service-icon" aria-hidden="true">◌</span><div><strong>Karya pengrajin lokal</strong><span>Didukung tiga mitra pilihan</span></div></article>
    <article class="home-service-item"><span class="service-icon" aria-hidden="true">↗</span><div><strong>Butuh rekomendasi?</strong><span><a href="{{ route('chat.index') }}">Ngobrol dengan kami</a></span></div></article>
</section>

<section class="home-collection section" aria-labelledby="collection-title">
    <div class="collection-heading">
        <div>
            <p class="home-eyebrow">DIPILIH UNTUKMU</p>
            <h2 id="collection-title">Teman di setiap nada.</h2>
            <p class="collection-intro">Lima seri gitar Bilary, masing-masing dengan karakter dan cerita kayunya sendiri.</p>
        </div>
        <a href="{{ route('products.index') }}" class="collection-all-link">Lihat semua produk <span aria-hidden="true">↗</span></a>
    </div>
    <div class="home-product-grid">
        @forelse($featuredGuitars as $g)
            <article class="home-product-card">
                <a href="{{ route('products.show', $g) }}" class="home-product-image" aria-label="Lihat {{ $g->name }}">
                    @if($g->photo_url)
                        <img src="{{ $g->photo_url }}" alt="{{ str_starts_with((string) $g->description, '[Ilustrasi katalog') ? 'Ilustrasi katalog untuk '.$g->name.', bukan foto resmi' : $g->name }}" loading="lazy">
                        @if(str_starts_with((string) $g->description, '[Ilustrasi katalog'))
                            <span class="catalog-art-label">Ilustrasi katalog</span>
                        @endif
                    @else
                        <div class="product-art-placeholder" aria-hidden="true"><span>♪</span><small>BILARY · {{ $loop->iteration }}</small></div>
                    @endif
                    <span class="home-product-number">0{{ $loop->iteration }}</span>
                    <span class="home-product-stock badge badge-{{ $g->stock_status === 'ready_stock' ? 'ready' : $g->stock_status }}">{{ $g->stockLabel() }}</span>
                </a>
                <div class="home-product-details">
                    <div class="product-title-row">
                        <div><span class="product-maker">BILARY GUITAR · {{ $g->series_line ? strtoupper($g->series_line) . ' LINE' : 'PILIHAN' }}</span><h3>{{ $g->name }}</h3></div>
                        <span class="product-price">Rp{{ number_format($g->price, 0, ',', '.') }}</span>
                    </div>
                    <p>{{ $g->wood_spec }}</p>
                    <a href="{{ route('products.show', $g) }}" class="product-card-link">Lihat detail <span aria-hidden="true">↗</span></a>
                </div>
            </article>
        @empty
            <div class="home-empty-state"><p>Belum ada data gitar.</p><span>Jalankan <code>php artisan db:seed</code> untuk memuat katalog contoh.</span></div>
        @endforelse
    </div>
</section>

<section class="home-guide section" aria-labelledby="guide-title">
    <div class="guide-heading">
        <p class="home-eyebrow">PANDUAN SINGKAT</p>
        <h2 id="guide-title">Mulai dari yang<br>paling cocok untukmu.</h2>
        <a href="{{ route('products.index') }}" class="guide-text-link">Temukan gitar pilihanmu <span aria-hidden="true">↗</span></a>
    </div>
    <div class="guide-list">
        <article class="guide-item"><span class="guide-index">01</span><div><h3>Nyaman digenggam</h3><p>Ukuran 3/4 Bilary Laras terasa ringkas dan ringan, pas untuk pelajar, pemula, atau sesi latihan sehari-hari.</p></div><span class="guide-mark" aria-hidden="true">↗</span></article>
        <article class="guide-item"><span class="guide-index">02</span><div><h3>Pilih rasa senarnya</h3><p>Nilon Bilary Sekar lembut di jari. Senar steel pada Alun, Gema, dan Wening memberi karakter akustik yang lebih nyaring.</p></div><span class="guide-mark" aria-hidden="true">↗</span></article>
        <article class="guide-item"><span class="guide-index">03</span><div><h3>Temukan karakter kayu</h3><p>Sapele pada Gema menawarkan nada hangat, sementara cypress pada Wening memberi proyeksi suara yang jernih.</p></div><span class="guide-mark" aria-hidden="true">↗</span></article>
    </div>
</section>

<section class="home-community section" aria-labelledby="community-title">
    <div class="community-story">
        <p class="home-eyebrow">DIBUAT LOKAL, DIMAINKAN DI MANA SAJA</p>
        <h2 id="community-title">Sebuah gitar.<br>Banyak cerita.</h2>
        <p>Di balik tiap gitar ada tangan pengrajin dan perhatian pada detail. Bilary bekerja bersama Gitar Cak Bi, Gitar Mesem Muharrom, dan Gitar Dul—lalu memastikan tiap pilihan sampai dengan kualitas yang layak kamu banggakan.</p>
        <a href="{{ route('chat.index') }}" class="home-button home-button-dark">Kenali Bilary lebih dekat <span aria-hidden="true">↗</span></a>
    </div>
    <div class="community-art" aria-hidden="true">
        <div class="community-art-circle community-art-circle-one"></div>
        <div class="community-art-circle community-art-circle-two"></div>
        <span class="community-quote-mark">“</span>
        <p>Dibuat oleh tangan.<br>Menemukan suaramu.</p>
        <span class="community-art-signature">BILARY GUITAR · SUKOHARJO</span>
        <span class="community-art-note">LOCAL<br>CRAFT<br>✳</span>
    </div>
</section>

<section class="home-offers section" aria-labelledby="offers-title">
    <div class="offer-heading"><div><p class="home-eyebrow">LEBIH BANYAK ALASAN UNTUK BERMAIN</p><h2 id="offers-title">Hal baik untuk member.</h2></div><a href="{{ route('register') }}" class="collection-all-link">Gabung komunitas <span aria-hidden="true">↗</span></a></div>
    <div class="offer-grid">
        @foreach($activeVouchers as $v)
            <article class="offer-card offer-card-voucher"><span class="offer-overline">KODE MEMBER · {{ $v->code }}</span><h3>{{ $v->title }}</h3><p>Diskon {{ $v->discount_type === 'percent' ? $v->discount_value . '%' : 'Rp' . number_format($v->discount_value, 0, ',', '.') }} untuk tier {{ strtoupper($v->target_tier) }}.</p><a href="{{ route('products.index') }}">Mulai belanja <span aria-hidden="true">↗</span></a></article>
        @endforeach
        <article class="offer-card offer-card-points"><span class="offer-overline">BILARY REWARDS</span><h3>Poinmu, ceritamu.</h3><p>Mulai dari bonus daftar member, poin belanja, hingga apresiasi untuk ulasan yang disetujui.</p><a href="{{ route('register') }}">Kenali program poin <span aria-hidden="true">↗</span></a></article>
    </div>
</section>

<section class="home-testimonials section" aria-labelledby="testimonials-title">
    <div class="offer-heading"><div><p class="home-eyebrow">CERITA DARI PARA PEMAIN</p><h2 id="testimonials-title">Nada yang sudah menemukan rumah.</h2>@if($avgRating)<p class="rating-summary">{{ number_format($avgRating, 1) }} <span aria-hidden="true">★</span> dari ulasan komunitas</p>@endif</div><a href="{{ route('testimonials.index') }}" class="collection-all-link">Baca cerita lainnya <span aria-hidden="true">↗</span></a></div>
    <div class="testimonial-grid">
        @forelse($approvedTestimonials as $t)
            <article class="testimonial-card"><div class="testimonial-stars" aria-label="{{ $t->rating }} dari 5 bintang">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</div><blockquote>“{{ $t->comment }}”</blockquote><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($t->user->name, 0, 1)) }}</span><div><strong>{{ $t->user->name }}</strong><span>{{ $t->user->tierLabel() }}</span></div></div></article>
        @empty
            <div class="home-empty-state"><p>Ruang ceritamu berikutnya dimulai di sini.</p><span>Jelajahi gitar pilihan Bilary dan bagikan pengalamanmu kepada komunitas.</span></div>
        @endforelse
    </div>
</section>
@endsection
