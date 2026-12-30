@extends('layouts.app')
@section('title', 'Live Chat — Bilary Guitar')
@section('body-class', 'chat-page')

@section('content')
<div class="card" style="max-width:720px; margin:0 auto;">
    <h2>Live Chat Layanan Pelanggan</h2>
    <p class="muted">Konsultasikan spesifikasi kayu, perbandingan seri, stok, atau pesanan custom langsung dengan tim Bilary Guitar (bisa diakses tamu maupun member).</p>

    <div class="chat-box">
        @forelse($messages as $m)
            <div class="bubble bubble-{{ $m->sender_type }}">
                {{ $m->message }}
                <small>{{ $m->sender_type === 'admin' ? 'Admin Bilary' : 'Anda' }} · {{ $m->created_at?->format('H:i') }}</small>
            </div>
        @empty
            <p class="muted" style="text-align:center;">Belum ada pesan. Kirim pertanyaan pertama Anda di bawah.</p>
        @endforelse
    </div>

    <form action="{{ route('chat.send') }}" method="POST" style="display:flex; gap:.6rem;">
        @csrf
        <input type="text" name="message" placeholder="Tulis pesan Anda..." required>
        <button type="submit" class="btn btn-primary">Kirim</button>
    </form>
</div>
@endsection
