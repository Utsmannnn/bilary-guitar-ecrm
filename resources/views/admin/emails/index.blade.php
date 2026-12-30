@extends('layouts.admin')
@section('title', 'Log Notifikasi Email — Bilary Guitar')
@section('body-class', 'admin-emails-page')

@section('content')
<h2 class="section-title">Log Notifikasi Email Otomatis</h2>
<p class="muted">Mencatat seluruh email selamat datang, konfirmasi pesanan, tiket pengaduan, kenaikan tier, dan promo. Gunakan <code>MAIL_MAILER=log</code> atau Mailtrap SMTP pada file <code>.env</code> saat uji lokal.</p>

<div class="table-wrap">
    <table>
        <thead><tr><th>Waktu</th><th>Penerima</th><th>Event</th><th>Subjek</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($logs as $l)
                <tr>
                    <td class="muted">{{ $l->sent_at?->format('d M Y H:i') }}</td>
                    <td>{{ $l->recipient_email }}</td>
                    <td><span class="badge badge-tier-classic">{{ strtoupper($l->event_type) }}</span></td>
                    <td>{{ $l->subject }}</td>
                    <td><span class="badge badge-{{ $l->status }}">{{ strtoupper($l->status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada log email.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
