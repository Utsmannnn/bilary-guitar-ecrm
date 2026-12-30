@extends('layouts.app')
@section('title', 'Pesan Gitar Custom — Bilary Guitar')
@section('body-class', 'custom-order-page')

@section('content')
<div class="card" style="max-width:650px; margin:0 auto;">
    <h2>Formulir Request Gitar Custom / Pre-Order</h2>
    <p class="muted">Ajukan spesifikasi kayu, bentuk bodi, ukuran, warna finishing, atau pemasangan pickup preamp. Estimasi harga dan waktu pengerjaan akan dikonfirmasi Admin bersama mitra pengrajin kami.</p>

    <form action="{{ route('orders.custom.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="custom_spec">Detail Spesifikasi Custom</label>
            <textarea id="custom_spec" name="custom_spec" required placeholder="Contoh: Top wood spruce, back & side sapele, cutaway, finishing satin natural, pasang pickup preamp...">{{ old('custom_spec') }}</textarea>
        </div>
        <div class="form-group">
            <label for="shipping_address">Alamat Pengiriman</label>
            <textarea id="shipping_address" name="shipping_address" required>{{ old('shipping_address') }}</textarea>
        </div>
        <div class="form-group">
            <label for="payment_method">Rencana Metode Pembayaran</label>
            <select id="payment_method" name="payment_method" required>
                <option value="transfer">Transfer Bank</option>
                <option value="qris">QRIS</option>
                <option value="cod_solo">COD Area Solo Raya</option>
            </select>
        </div>
        <div class="form-group checkbox-row">
            <input type="checkbox" id="packing_kayu" name="packing_kayu" value="1">
            <label for="packing_kayu" style="margin:0;">Tambahkan Packing Kayu (Rp50.000 — tarif awal simulasi)</label>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Pengajuan Custom</button>
    </form>
</div>
@endsection
