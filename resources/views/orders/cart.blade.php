@extends('layouts.app')
@section('title', 'Keranjang Belanja — Bilary Guitar')
@section('body-class', 'cart-page')

@section('content')
<h2 class="section-title">Keranjang Belanja</h2>

@if(empty($items))
    <div class="card">
        <p class="muted">Keranjang belanja masih kosong.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Lihat Katalog Gitar</a>
    </div>
@else
    <div class="table-wrap" style="margin-bottom:1.25rem;">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $row)
                    <tr>
                        <td>
                            <strong>{{ $row['product']->name }}</strong>
                            @if($row['is_bundle']) <span class="badge badge-approved">Bundel</span> @endif
                        </td>
                        <td>Rp{{ number_format($row['product']->price, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('orders.cart.update', $row['product']) }}" method="POST" style="display:flex; gap:.4rem; max-width:140px;">
                                @csrf @method('PATCH')
                                <input type="number" name="qty" value="{{ $row['qty'] }}" min="0" max="50">
                                <button type="submit" class="btn btn-sm btn-light">Ubah</button>
                            </form>
                        </td>
                        <td><strong>Rp{{ number_format($row['subtotal'], 0, ',', '.') }}</strong></td>
                        <td>
                            <form action="{{ route('orders.cart.remove', $row['product']) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($bundleSuggestions->isNotEmpty())
        <div class="card" style="margin-bottom:1.25rem; background:var(--amber-soft); border-color:#f4d3a1;">
            <h3>Lengkapi Paket Cross-Selling Anda</h3>
            <div style="display:flex; flex-wrap:wrap; gap:.6rem; margin-top:.6rem;">
                @foreach($bundleSuggestions as $bs)
                    <form action="{{ route('orders.cart.add', $bs) }}" method="POST">
                        @csrf
                        <input type="hidden" name="qty" value="1">
                        <input type="hidden" name="is_bundle" value="1">
                        <button type="submit" class="btn btn-sm btn-dark">+ {{ $bs->name }} (Rp{{ number_format($bs->price, 0, ',', '.') }})</button>
                    </form>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-2">
        <div class="card">
            <h3>Kode Voucher Tersedia</h3>
            <ul class="muted">
                @foreach($availableVouchers as $v)
                    <li><strong>{{ $v->code }}</strong> — {{ $v->title }} (tier: {{ strtoupper($v->target_tier) }})</li>
                @endforeach
            </ul>
            <p class="muted">Subtotal produk saat ini: <strong>Rp{{ number_format($subtotal, 0, ',', '.') }}</strong></p>
            <p class="muted">Poin loyalitas (+10 per kelipatan Rp50.000 nilai bersih produk) baru ditambahkan setelah pembayaran diverifikasi <strong>Lunas</strong> dan pesanan <strong>Selesai</strong>.</p>
        </div>

        <div class="card">
            <h3>Checkout Pesanan</h3>
            @guest
                <p class="muted">Silakan login atau daftar member terlebih dahulu untuk melanjutkan checkout dan klaim voucher member baru.</p>
                <a href="{{ route('login') }}" class="btn btn-primary">Login untuk Checkout</a>
                <a href="{{ route('register') }}" class="btn btn-light">Daftar Baru</a>
            @else
                <form action="{{ route('orders.checkout') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="shipping_address">Alamat Pengiriman Lengkap</label>
                        <textarea id="shipping_address" name="shipping_address" required placeholder="Jalan, kecamatan, kota, kode pos...">{{ old('shipping_address') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="payment_method">Metode Pembayaran</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer Bank</option>
                            <option value="qris" @selected(old('payment_method') === 'qris')>QRIS</option>
                            <option value="cod_solo" @selected(old('payment_method') === 'cod_solo')>COD Area Solo Raya</option>
                        </select>
                    </div>
                    <div class="form-group checkbox-row">
                        <input type="checkbox" id="packing_kayu" name="packing_kayu" value="1" @checked(old('packing_kayu'))>
                        <label for="packing_kayu" style="margin:0;">Tambahkan Packing Kayu (Rp50.000 — tarif awal simulasi)</label>
                    </div>
                    <div class="form-group">
                        <label for="voucher_code">Kode Voucher (opsional)</label>
                        <input type="text" id="voucher_code" name="voucher_code" value="{{ old('voucher_code') }}" placeholder="mis. NEWMEMBER20 atau CLASSIC25K">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Konfirmasi Pesanan</button>
                </form>
            @endguest
        </div>
    </div>
@endif
@endsection
