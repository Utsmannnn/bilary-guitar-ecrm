@extends('layouts.app')
@section('title', 'Profil & Riwayat Pembelian — Bilary Guitar')
@section('body-class', 'profile-page')

@section('content')
<div class="grid grid-4" style="margin-bottom:1.5rem;">
    <div class="card">
        <div class="muted">Halo,</div>
        <h3>{{ $user->name }}</h3>
        <div class="muted">{{ $user->email }}</div>
    </div>
    <div class="card">
        <div class="muted">Membership Tier</div>
        <div style="margin-top:.3rem;"><span class="badge badge-tier-{{ $user->membership_tier }}" style="font-size:.95rem;">{{ $user->tierLabel() }}</span></div>
        <div class="muted" style="margin-top:.35rem;">Kode Referral: <strong>{{ $user->referral_code }}</strong></div>
    </div>
    <div class="card">
        <div class="muted">Saldo Poin Loyalitas</div>
        <div class="kpi-val">{{ $user->points_balance }}</div>
        <a href="{{ route('loyalty.index') }}" class="btn btn-sm btn-light">Lihat Riwayat Poin</a>
    </div>
    <div class="card">
        <div class="muted">Total Pesanan / Tiket</div>
        <div class="kpi-val">{{ $orders->count() }} / {{ $complaints->count() }}</div>
        <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-light">Buka Pengaduan</a>
    </div>
</div>

<section class="section">
    <h2 class="section-title">Riwayat Pembelian &amp; Pesanan Custom</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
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
                        <td><strong>{{ $o->order_code }}</strong><br><span class="muted">{{ $o->created_at?->format('d M Y') }}</span></td>
                        <td>{{ strtoupper($o->order_type) }}</td>
                        <td>Rp{{ number_format($o->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $o->payment_status }}">{{ strtoupper($o->payment_status) }}</span></td>
                        <td><span class="badge badge-{{ $o->order_status }}">{{ strtoupper($o->order_status) }}</span></td>
                        <td>+{{ $o->points_earned }}</td>
                        <td><a href="{{ route('orders.show', $o) }}" class="btn btn-sm btn-dark">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Belum ada transaksi. <a href="{{ route('products.index') }}">Mulai belanja gitar</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
