@extends('layouts.admin')
@section('title', 'Data Pelanggan & Zoho — Bilary Guitar')
@section('body-class', 'admin-customers-page')

@section('content')
<div class="section-title">
    <span>Database Pelanggan CRM</span>
    <a href="{{ route('admin.customers.export') }}" class="btn btn-sm btn-primary">Export CSV (Zoho CRM / Campaigns)</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nama &amp; Kontak</th>
                <th>Tier</th>
                <th>Saldo Poin</th>
                <th>Referral</th>
                <th>Pesanan</th>
                <th>Total Belanja Lunas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $c)
                <tr>
                    <td><strong>{{ $c->name }}</strong><div class="muted">{{ $c->email }} · {{ $c->phone_wa ?? '-' }}</div></td>
                    <td><span class="badge badge-tier-{{ $c->membership_tier }}">{{ $c->tierLabel() }}</span></td>
                    <td><strong>{{ $c->points_balance }}</strong></td>
                    <td class="muted">{{ $c->referral_code ?? '-' }}</td>
                    <td>{{ $c->orders_count }}</td>
                    <td>Rp{{ number_format((int) ($c->total_paid_spend ?? 0), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada pelanggan terdaftar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
