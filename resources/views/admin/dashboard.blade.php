@extends('layouts.admin')
@section('title', 'Dashboard CRM — Bilary Guitar')
@section('body-class', 'admin-dashboard-page')

@section('content')
<h2 class="section-title">Dashboard CRM &amp; Laporan Analitik</h2>

<div class="grid grid-4" style="margin-bottom:1.25rem;">
    <div class="card">
        <div class="muted">Total Pelanggan</div>
        <div class="kpi-val">{{ $totalCustomers }}</div>
    </div>
    <div class="card">
        <div class="muted">Total Pesanan</div>
        <div class="kpi-val">{{ $totalOrders }}</div>
    </div>
    <div class="card">
        <div class="muted">Omzet Lunas</div>
        <div class="kpi-val" style="font-size:1.3rem;">Rp{{ number_format($paidRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="card">
        <div class="muted">Rating / Tiket Aktif</div>
        <div class="kpi-val">{{ $avgRating ? number_format($avgRating, 1) : '-' }} / {{ $openComplaints }}</div>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom:1.25rem;">
    <div class="card">
        <h3>Distribusi Membership Tier</h3>
        <div class="table-wrap"><table>
            <thead><tr><th>Tier</th><th>Jumlah Member</th></tr></thead>
            <tbody>
                <tr><td><span class="badge badge-tier-acoustic">ACOUSTIC</span> (&lt;500 poin)</td><td>{{ $tierDistribution['acoustic'] ?? 0 }}</td></tr>
                <tr><td><span class="badge badge-tier-classic">CLASSIC</span> (500–999 poin)</td><td>{{ $tierDistribution['classic'] ?? 0 }}</td></tr>
                <tr><td><span class="badge badge-tier-maestro">MAESTRO</span> (≥1.000 poin)</td><td>{{ $tierDistribution['maestro'] ?? 0 }}</td></tr>
            </tbody>
        </table></div>
    </div>

    <div class="card">
        <h3>Rekap Keluhan per Kategori (Evaluasi QC Pengrajin)</h3>
        <div class="table-wrap"><table>
            <thead><tr><th>Kategori</th><th>Jumlah Tiket</th></tr></thead>
            <tbody>
                @foreach($categories as $key => $label)
                    <tr><td>{{ $label }}</td><td>{{ $complaintsByCategory[$key] ?? 0 }}</td></tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom:1.25rem;">
    <div class="card">
        <h3>Produk Terlaris</h3>
        <div class="table-wrap"><table>
            <thead><tr><th>Produk</th><th>Qty Terjual</th></tr></thead>
            <tbody>
                @forelse($topProducts as $tp)
                    <tr><td>{{ $tp->item_name }}</td><td>{{ $tp->total_qty }}</td></tr>
                @empty
                    <tr><td colspan="2" class="muted">Belum ada data penjualan.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div>

    <div class="card">
        <h3>Peringatan Stok Menipis / PO</h3>
        <div class="table-wrap"><table>
            <thead><tr><th>Produk</th><th>Stok</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($lowStockProducts as $lp)
                    <tr>
                        <td>{{ $lp->name }}</td>
                        <td>{{ $lp->stock_qty }}</td>
                        <td><span class="badge badge-{{ $lp->stock_status }}">{{ $lp->stockLabel() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="muted">Seluruh stok aman.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>

<div class="card">
    <h3>Pesanan Terbaru</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Tipe</th><th>Total</th><th>Bayar</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($recentOrders as $ro)
                    <tr>
                        <td><strong>{{ $ro->order_code }}</strong></td>
                        <td>{{ $ro->user->name }}</td>
                        <td>{{ strtoupper($ro->order_type) }}</td>
                        <td>Rp{{ number_format($ro->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $ro->payment_status }}">{{ strtoupper($ro->payment_status) }}</span></td>
                        <td><span class="badge badge-{{ $ro->order_status }}">{{ strtoupper($ro->order_status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
