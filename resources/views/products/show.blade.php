@extends('layouts.app')
@section('title', $product->name . ' — Bilary Guitar')
@section('body-class', 'product-page')

@section('content')
<p class="product-back-link"><a href="{{ route('products.index') }}">&larr; Kembali ke Katalog</a></p>

<div class="grid grid-2 product-detail-layout">
    <div class="card product-gallery">
        @if($product->photo_url)
            <img src="{{ $product->photo_url }}" alt="{{ str_starts_with((string) $product->description, '[Ilustrasi katalog') ? 'Ilustrasi katalog untuk '.$product->name.', bukan foto resmi' : $product->name }}" class="thumb" style="height:320px;">
            @if(str_starts_with((string) $product->description, '[Ilustrasi katalog'))
                <p class="catalog-demo-photo" role="note">Ilustrasi katalog khusus produk ini — bukan foto resmi.</p>
            @endif
        @else
            <div class="thumb" style="height:320px; font-size:1.3rem;">{{ $product->name }}</div>
        @endif
    </div>

    <div class="card product-detail-card">
        <span class="badge badge-{{ $product->stock_status === 'ready_stock' ? 'ready' : $product->stock_status }}">{{ $product->stockLabel() }}</span>
        @if($product->series_line)
            <span class="badge badge-tier-{{ $product->series_line === 'premium' ? 'maestro' : 'classic' }}">{{ strtoupper($product->series_line) }} LINE</span>
        @endif
        <p class="product-detail-eyebrow">{{ strtoupper($product->type) }}{{ $product->series_line ? ' · ' . strtoupper($product->series_line) . ' LINE' : '' }}</p>
        <h1 class="product-detail-title">{{ $product->name }}</h1>
        <div class="price product-detail-price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
        @if(str_contains((string) $product->description, 'Harga awal simulasi'))
            <p class="catalog-demo-price" role="note">Harga simulasi · konfirmasi ke admin sebelum checkout.</p>
        @endif
        <p>{{ $product->description }}</p>
        <ul class="muted">
            @if($product->wood_spec)<li><strong>Spesifikasi:</strong> {{ $product->wood_spec }}</li>@endif
            @if($product->artisan_source)<li><strong>Mitra Pengrajin:</strong> {{ $product->artisan_source }}</li>@endif
            <li><strong>Status Stok:</strong> {{ $product->stockLabel() }} ({{ $product->stock_status === 'po' ? 'dibuat sesuai pesanan' : $product->stock_qty . ' unit' }})</li>
        </ul>

        @if($product->isSafeSoundcheckUrl())
            <p><a href="{{ $product->soundcheck_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-light">Putar / Buka Audio Soundcheck</a></p>
        @else
            <p class="muted">Tautan audio soundcheck belum ditambahkan untuk produk ini. Tanya via <a href="{{ route('chat.index') }}">Live Chat</a>.</p>
        @endif

        <form action="{{ route('orders.cart.add', $product) }}" method="POST" style="margin-top:1rem;">
            @csrf
            <div class="form-group" style="max-width:140px;">
                <label for="qty">Jumlah</label>
                <input type="number" id="qty" name="qty" value="1" min="1" max="50">
            </div>
            <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
        </form>
    </div>
</div>

@if($bundleItems->isNotEmpty() && $product->type === 'gitar')
<section class="section" style="margin-top:2rem;">
    <h2 class="section-title">Rekomendasi Cross-Selling (Bundel Aksesori)</h2>
    <div class="grid grid-3">
        @foreach($bundleItems as $b)
            <div class="card">
                <h3>{{ $b->name }}</h3>
                <div class="price">Rp{{ number_format($b->price, 0, ',', '.') }}</div>
                @if(str_contains((string) $b->description, 'Harga awal simulasi'))
                    <p class="catalog-demo-price" role="note">Harga simulasi · konfirmasi ke admin.</p>
                @endif
                <p class="muted">{{ $b->description }}</p>
                <form action="{{ route('orders.cart.add', $b) }}" method="POST">
                    @csrf
                    <input type="hidden" name="qty" value="1">
                    <input type="hidden" name="is_bundle" value="1">
                    <button type="submit" class="btn btn-sm btn-dark">+ Tambah ke Paket</button>
                </form>
            </div>
        @endforeach
    </div>
</section>
@endif

@if($upsellItems->isNotEmpty())
<section class="section">
    <h2 class="section-title">Rekomendasi Up-Selling (Naik Kelas / Upgrade)</h2>
    <div class="grid grid-3">
        @foreach($upsellItems as $u)
            <div class="card">
                <h3>{{ $u->name }}</h3>
                <div class="price">Rp{{ number_format($u->price, 0, ',', '.') }}</div>
                @if(str_contains((string) $u->description, 'Harga awal simulasi'))
                    <p class="catalog-demo-price" role="note">Harga simulasi · konfirmasi ke admin.</p>
                @endif
                <p class="muted">{{ $u->wood_spec ?? $u->description }}</p>
                <a href="{{ route('products.show', $u) }}" class="btn btn-sm btn-light">Lihat Opsi Upgrade</a>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
