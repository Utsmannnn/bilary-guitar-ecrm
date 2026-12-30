@extends('layouts.app')
@section('title', 'Poin & Membership Tier — Bilary Guitar')
@section('body-class', 'loyalty-page')

@section('content')
<div class="grid grid-2" style="margin-bottom:1.5rem;">
    <div class="card" style="background:var(--amber-soft); border-color:#f4d3a1;">
        <div class="muted">Status Keanggotaan Saat Ini</div>
        <h2 style="margin:.3rem 0;">
            <span class="badge badge-tier-{{ $user->membership_tier }}" style="font-size:1.1rem;">{{ $user->tierLabel() }}</span>
            &nbsp; {{ $user->points_balance }} Poin
        </h2>
        <p class="muted">Poin berlaku selamanya tanpa kedaluwarsa selama akun member aktif.</p>
        @if($nextTierName)
            <p><strong>{{ $pointsNeeded }} poin lagi</strong> untuk naik ke tier <strong>{{ $nextTierName }}</strong>!</p>
        @else
            <p><strong>Selamat!</strong> Anda telah mencapai tier tertinggi <strong>Maestro</strong>.</p>
        @endif
        <p class="muted">Kode Referral Anda: <strong>{{ $user->referral_code }}</strong></p>
    </div>

    <div class="card">
        <h3>Benefit Tier Aktif Anda ({{ $user->tierLabel() }})</h3>
        <ul>
            @foreach($user->tierBenefits() as $b)
                <li>{{ $b }}</li>
            @endforeach
        </ul>
        <p class="muted">Poin belanja dicatat setelah pembayaran lunas dan pesanan selesai. Aktivitas lain yang memenuhi syarat dapat tercatat pada riwayat poin.</p>
    </div>
</div>

<section class="section">
    <h2 class="section-title">Riwayat Perolehan Poin</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Sumber</th><th>Perubahan</th><th>Keterangan</th></tr></thead>
            <tbody>
                @forelse($pointLogs as $log)
                    <tr>
                        <td>{{ $log->created_at?->format('d M Y, H:i') }}</td>
                        <td><span class="badge badge-tier-classic">{{ strtoupper($log->source) }}</span></td>
                        <td><strong>{{ $log->points_change >= 0 ? '+' : '' }}{{ $log->points_change }}</strong></td>
                        <td>{{ $log->description }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">Belum ada catatan poin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
