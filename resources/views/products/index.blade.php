@extends('layouts.app')
@section('title', 'Katalog Produk — Bilary Guitar')
@section('body-class', 'catalog-page')

@section('content')
<div class="section-title catalog-heading">
    <div>
        <p class="catalog-kicker">BILARY GUITAR · KATALOG</p>
        <h1>Karya lokal, siap dimainkan.</h1>
        <p class="muted">Gitar, aksesori, dan layanan dari mitra pengrajin Bilary.</p>
    </div>
    <a href="{{ route('orders.custom') }}" class="btn btn-sm btn-primary">Ajukan Gitar Custom / PO</a>
</div>

<form method="GET" action="{{ route('products.index') }}" class="card catalog-filter" aria-label="Filter katalog">
    <div class="grid grid-4" style="align-items:end;">
        <div class="form-group" style="margin:0;">
            <label for="q">Cari Produk / Kayu</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="mis. sapele, Laras, senar...">
        </div>
        <div class="form-group" style="margin:0;">
            <label for="type">Kategori</label>
            <select id="type" name="type">
                <option value="">Semua Kategori</option>
                <option value="gitar" @selected(request('type') === 'gitar')>Gitar</option>
                <option value="aksesoris" @selected(request('type') === 'aksesoris')>Aksesori</option>
                <option value="jasa" @selected(request('type') === 'jasa')>Jasa &amp; Upgrade</option>
            </select>
        </div>
        <div class="form-group" style="margin:0;">
            <label for="series_line">Lini Seri</label>
            <select id="series_line" name="series_line">
                <option value="">Semua Lini</option>
                <option value="classic" @selected(request('series_line') === 'classic')>Classic Line</option>
                <option value="premium" @selected(request('series_line') === 'premium')>Premium Line</option>
            </select>
        </div>
        <div style="display:flex; gap:.5rem;">
            <button type="submit" class="btn btn-dark">Filter</button>
            <a href="{{ route('products.index') }}" class="btn btn-light">Reset</a>
        </div>
    </div>
</form>

<div class="grid grid-3">
    @forelse($products as $p)
        <article class="card catalog-product-card">
            @if($p->photo_url)
                <img src="{{ $p->photo_url }}" alt="{{ str_starts_with((string) $p->description, '[Ilustrasi katalog') ? 'Ilustrasi katalog untuk '.$p->name.', bukan foto resmi' : $p->name }}" class="thumb">
                @if(str_starts_with((string) $p->description, '[Ilustrasi katalog'))
                    <p class="catalog-demo-photo" role="note">Ilustrasi katalog khusus produk ini — bukan foto resmi.</p>
                @endif
            @else
                <div class="thumb">{{ $p->name }}</div>
            @endif
            <div style="display:flex; gap:.35rem; flex-wrap:wrap; margin-bottom:.4rem;">
                <span class="badge badge-{{ $p->stock_status === 'ready_stock' ? 'ready' : $p->stock_status }}">{{ $p->stockLabel() }}</span>
                <span class="badge badge-tier-acoustic">{{ strtoupper($p->type) }}</span>
                @if($p->series_line)
                    <span class="badge badge-tier-{{ $p->series_line === 'premium' ? 'maestro' : 'classic' }}">{{ strtoupper($p->series_line) }}</span>
                @endif
            </div>
            <h3>{{ $p->name }}</h3>
            @if($p->wood_spec)
                <p class="muted" style="margin:.2rem 0;">{{ $p->wood_spec }}</p>
            @endif
            <div class="price">Rp{{ number_format($p->price, 0, ',', '.') }}</div>
            @if(str_contains((string) $p->description, 'Harga awal simulasi'))
                <p class="catalog-demo-price" role="note">Harga simulasi · konfirmasi ke admin</p>
            @endif
            <p class="muted">Stok: {{ $p->stock_status === 'po' ? 'Pre-Order' : $p->stock_qty . ' unit' }}</p>
            <div class="catalog-card-actions">
                <a href="{{ route('products.show', $p) }}" class="btn btn-sm btn-dark">Lihat Detail</a>
                @if($p->isSafeSoundcheckUrl())
                    <a href="{{ $p->soundcheck_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-light">Audio Soundcheck</a>
                @endif
            </div>
        </article>
    @empty
        <div class="card"><p class="muted">Produk tidak ditemukan.</p></div>
    @endforelse
</div>
@endsection
