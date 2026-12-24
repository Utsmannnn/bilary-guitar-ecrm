@extends('layouts.app')
@section('title', $product->name . ' — Bilary Guitar')

@section('content')
<p><a href="{{ route('products.index') }}">&larr; Kembali ke Katalog</a></p>

<div class="grid grid-2" style="align-items:start;">
    <div class="card">
        @if($product->photo_url)
            <img src="{{ $product->photo_url }}" alt="{{ $product->name }}" class="thumb" style="height:320px;">
        @else
            <div class="thumb" style="height:320px; font-size:1.3rem;">{{ $product->name }}</div>
        @endif
    </div>

    <div class="card">
        <span class="badge badge-{{ $product->stock_status === 'ready_stock' ? 'ready' : $product->stock_status }}">{{ $product->stockLabel() }}</span>
        @if($product->series_line)
            <span class="badge badge-tier-{{ $product->series_line === 'premium' ? 'maestro' : 'classic' }}">{{ strtoupper($product->series_line) }} LINE</span>
        @endif
        <h2 style="margin:.5rem 0 .25rem;">{{ $product->name }}</h2>
        <div class="price" style="font-size:1.5rem;">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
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
                <p class="muted">{{ $u->wood_spec ?? $u->description }}</p>
                <a href="{{ route('products.show', $u) }}" class="btn btn-sm btn-light">Lihat Opsi Upgrade</a>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
