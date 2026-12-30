@extends('layouts.admin')
@section('title', 'Proses Pesanan ' . $order->order_code)
@section('body-class', 'admin-order-page')

@section('content')
<p><a href="{{ route('admin.orders.index') }}">&larr; Kembali ke Daftar Pesanan</a></p>

<div class="grid grid-2" style="align-items:start;">
    <div class="card">
        <h2>{{ $order->order_code }}</h2>
        <p class="muted">Pelanggan: <strong>{{ $order->user->name }}</strong> ({{ $order->user->email }})<br>
        Alamat: {{ $order->shipping_address }}<br>
        Metode: {{ strtoupper($order->payment_method) }} · Tipe: {{ strtoupper($order->order_type) }}</p>

        @if($order->order_type === 'custom')
            <div class="alert alert-info"><strong>Spesifikasi Custom:</strong><br>{{ $order->custom_spec }}</div>
        @else
            <div class="table-wrap" style="margin:.7rem 0;">
                <table>
                    <thead><tr><th>Item</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $it)
                            <tr><td>{{ $it->item_name }}</td><td>{{ $it->qty }}</td><td>Rp{{ number_format($it->subtotal, 0, ',', '.') }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <p>
            Subtotal: Rp{{ number_format($order->subtotal, 0, ',', '.') }}<br>
            Diskon: -Rp{{ number_format($order->discount_amount, 0, ',', '.') }}<br>
            Packing Kayu: Rp{{ number_format($order->packing_fee, 0, ',', '.') }}<br>
            <strong>Total: Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong><br>
            Poin tercatat: <strong>+{{ $order->points_earned }}</strong>
        </p>

        @if($order->payment_proof)
            <p><a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-light">Lihat Bukti Pembayaran</a></p>
        @endif
    </div>

    <div class="card">
        <h3>Perbarui Status &amp; Verifikasi Pembayaran</h3>
        <p class="muted">Poin loyalitas (+10/Rp50.000) hanya ditambahkan otomatis ketika <strong>Paid + Selesai</strong>. Pesanan batal tidak pernah mendapat poin.</p>

        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf @method('PATCH')
            @if($order->order_type === 'custom')
                <div class="form-group">
                    <label for="subtotal">Tetapkan Harga Estimasi Custom (Rp)</label>
                    <input type="number" id="subtotal" name="subtotal" min="0" value="{{ old('subtotal', $order->subtotal) }}">
                </div>
            @endif
            <div class="form-group">
                <label for="payment_status">Status Pembayaran</label>
                <select id="payment_status" name="payment_status" required>
                    <option value="unpaid" @selected($order->payment_status === 'unpaid')>Unpaid (Belum Lunas)</option>
                    <option value="paid" @selected($order->payment_status === 'paid')>Paid (Lunas Terverifikasi)</option>
                </select>
            </div>
            <div class="form-group">
                <label for="order_status">Status Pesanan</label>
                <select id="order_status" name="order_status" required>
                    @foreach(['pending', 'diproses', 'dikirim', 'selesai', 'batal'] as $st)
                        <option value="{{ $st }}" @selected($order->order_status === $st)>{{ strtoupper($st) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Perubahan Status</button>
        </form>
    </div>
</div>
@endsection
