@extends('layouts.admin')
@section('title', ($product->exists ? 'Edit Produk' : 'Tambah Produk') . ' — Bilary Guitar')
@section('body-class', 'admin-product-form-page')

@section('content')
<p><a href="{{ route('admin.products.index') }}">&larr; Kembali ke Daftar Produk</a></p>

<div class="card">
    <h2>{{ $product->exists ? 'Edit Produk: ' . $product->name : 'Tambah Produk Baru' }}</h2>
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <div class="grid grid-2">
            <div class="form-group">
                <label for="name">Nama Produk</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="form-group">
                <label for="type">Tipe</label>
                <select id="type" name="type" required>
                    <option value="gitar" @selected(old('type', $product->type) === 'gitar')>Gitar</option>
                    <option value="aksesoris" @selected(old('type', $product->type) === 'aksesoris')>Aksesori</option>
                    <option value="jasa" @selected(old('type', $product->type) === 'jasa')>Jasa / Upgrade</option>
                </select>
            </div>
            <div class="form-group">
                <label for="series_line">Lini Seri (opsional)</label>
                <select id="series_line" name="series_line">
                    <option value="">-- Tidak Ada --</option>
                    <option value="classic" @selected(old('series_line', $product->series_line) === 'classic')>Classic Line</option>
                    <option value="premium" @selected(old('series_line', $product->series_line) === 'premium')>Premium Line</option>
                </select>
            </div>
            <div class="form-group">
                <label for="wood_spec">Spesifikasi Kayu / Ukuran</label>
                <input type="text" id="wood_spec" name="wood_spec" value="{{ old('wood_spec', $product->wood_spec) }}">
            </div>
            <div class="form-group">
                <label for="price">Harga (Rp)</label>
                <input type="number" id="price" name="price" min="0" value="{{ old('price', $product->price) }}" required>
                @if(str_contains((string) $product->description, 'Harga awal simulasi'))
                    <small class="catalog-demo-price" role="note">Harga ini ditandai simulasi; verifikasi sebelum ditampilkan sebagai harga resmi.</small>
                @endif
            </div>
            <div class="form-group">
                <label for="stock_qty">Jumlah Stok</label>
                <input type="number" id="stock_qty" name="stock_qty" min="0" value="{{ old('stock_qty', $product->stock_qty) }}" required>
            </div>
            <div class="form-group">
                <label for="stock_status">Status Stok</label>
                <select id="stock_status" name="stock_status" required>
                    <option value="ready_stock" @selected(old('stock_status', $product->stock_status) === 'ready_stock')>Ready Stock</option>
                    <option value="menipis" @selected(old('stock_status', $product->stock_status) === 'menipis')>Stok Menipis</option>
                    <option value="po" @selected(old('stock_status', $product->stock_status) === 'po')>Pre-Order (PO)</option>
                </select>
            </div>
            <div class="form-group">
                <label for="artisan_source">Mitra Pengrajin</label>
                <input type="text" id="artisan_source" name="artisan_source" value="{{ old('artisan_source', $product->artisan_source) }}" placeholder="Gitar Cak Bi / Mesem Muharrom / Dul">
            </div>
            <div class="form-group">
                <label for="soundcheck_url">Tautan Audio Soundcheck (URL)</label>
                <input type="url" id="soundcheck_url" name="soundcheck_url" value="{{ old('soundcheck_url', $product->soundcheck_url) }}" placeholder="https://...">
            </div>
            <div class="form-group">
                <label for="photo_url">Tautan Foto Produk (URL)</label>
                <input type="url" id="photo_url" name="photo_url" value="{{ old('photo_url', $product->photo_url) }}" placeholder="https://...">
            </div>
        </div>
        <div class="form-group checkbox-row">
            <input type="checkbox" id="is_bundle_item" name="is_bundle_item" value="1" @checked(old('is_bundle_item', $product->is_bundle_item))>
            <label for="is_bundle_item" style="margin:0;">Tampilkan sebagai rekomendasi Cross-Selling (Bundel Aksesori)</label>
        </div>
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">{{ $product->exists ? 'Simpan Perubahan' : 'Tambah Produk' }}</button>
    </form>
</div>
@endsection
