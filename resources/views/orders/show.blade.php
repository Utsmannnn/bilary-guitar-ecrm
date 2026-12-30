@extends('layouts.app')
@section('title', 'Invoice ' . $order->order_code . ' — Bilary Guitar')
@section('body-class', 'order-page')

@section('content')
<p><a href="{{ route('profile.index') }}">&larr; Kembali ke Riwayat Pembelian</a></p>

<div class="grid grid-2" style="align-items:start;">
    <div class="card">
        <h2>Invoice {{ $order->order_code }}</h2>
        <p class="muted">Tanggal: {{ $order->created_at?->format('d M Y, H:i') }} WIB · Tipe: <strong>{{ strtoupper($order->order_type) }}</strong></p>
        <p>
            Status Pembayaran: <span class="badge badge-{{ $order->payment_status }}">{{ strtoupper($order->payment_status) }}</span>
            Status Pesanan: <span class="badge badge-{{ $order->order_status }}">{{ strtoupper($order->order_status) }}</span>
        </p>

        @if($order->order_type === 'custom')
            <div class="alert alert-info"><strong>Spesifikasi Custom:</strong><br>{{ $order->custom_spec }}</div>
        @else
            <div class="table-wrap" style="margin:.8rem 0;">
                <table>
                    <thead><tr><th>Item</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $it)
                            <tr>
                                <td>{{ $it->item_name }}</td>
                                <td>{{ $it->qty }}</td>
                                <td>Rp{{ number_format($it->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <p>
            Subtotal Produk: <strong>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</strong><br>
            Diskon Voucher @if($order->voucher)({{ $order->voucher->code }})@endif: <strong>-Rp{{ number_format($order->discount_amount, 0, ',', '.') }}</strong><br>
            Packing Kayu: <strong>Rp{{ number_format($order->packing_fee, 0, ',', '.') }}</strong><br>
            <span class="price">Total Tagihan: Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span><br>
            Poin Diperoleh: <strong>{{ $order->points_earned > 0 ? '+' . $order->points_earned . ' poin' : '0 poin (ditambahkan setelah Lunas & Selesai)' }}</strong>
        </p>
        <p class="muted"><strong>Alamat:</strong> {{ $order->shipping_address }}<br><strong>Metode Bayar:</strong> {{ strtoupper($order->payment_method) }}</p>
    </div>

    <div class="card">
        <h3>Konfirmasi Pembayaran</h3>
        @if($order->payment_status === 'paid')
            <div class="alert alert-success">Pembayaran telah diverifikasi Lunas oleh Admin.</div>
        @else
            <p class="muted">Unggah bukti transfer/QRIS (format JPG/PNG/WEBP maks. 2MB) agar Admin dapat segera memverifikasi pesanan Anda.</p>
            <form action="{{ route('orders.proof', $order) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <input type="file" name="payment_proof" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Unggah Bukti Pembayaran</button>
            </form>
        @endif

        @if($order->payment_proof)
            <p style="margin-top:.8rem;"><a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-light">Lihat Bukti Pembayaran</a></p>
        @endif

        @if($order->order_status === 'selesai' && !$order->testimonial && auth()->id() === $order->user_id)
            <hr style="margin:1.25rem 0; border:none; border-top:1px solid var(--border);">
            <h3>Beri Ulasan</h3>
            <form action="{{ route('testimonials.store', $order) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="rating">Rating (1–5)</label>
                    <input type="number" id="rating" name="rating" min="1" max="5" value="5" required>
                </div>
                <div class="form-group">
                    <label for="comment">Komentar</label>
                    <textarea id="comment" name="comment" required placeholder="Bagaimana kualitas suara, finishing, dan layanan kami?"></textarea>
                </div>
                <button type="submit" class="btn btn-dark btn-sm">Kirim Ulasan</button>
            </form>
        @endif
    </div>
</div>
@endsection
