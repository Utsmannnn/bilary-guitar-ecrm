@extends('layouts.admin')
@section('title', 'Verifikasi Pesanan — Bilary Guitar')
@section('body-class', 'admin-orders-page')

@section('content')
<h2 class="section-title">Kelola &amp; Verifikasi Pesanan</h2>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Tipe</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Status</th>
                <th>Poin</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $o)
                <tr>
                    <td><strong>{{ $o->order_code }}</strong><div class="muted">{{ $o->created_at?->format('d M Y H:i') }}</div></td>
                    <td>{{ $o->user->name }}</td>
                    <td>{{ strtoupper($o->order_type) }}</td>
                    <td>Rp{{ number_format($o->total_amount, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ $o->payment_status }}">{{ strtoupper($o->payment_status) }}</span></td>
                    <td><span class="badge badge-{{ $o->order_status }}">{{ strtoupper($o->order_status) }}</span></td>
                    <td>+{{ $o->points_earned }}</td>
                    <td><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-dark">Proses</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">Belum ada pesanan masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
