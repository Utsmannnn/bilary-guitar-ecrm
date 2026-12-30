@extends('layouts.app')
@section('title', 'Testimoni Pelanggan — Bilary Guitar')
@section('body-class', 'testimonials-page')

@section('content')
<h2 class="section-title">
    <span>Testimoni &amp; Rating Pelanggan</span>
    @if($avgRating)
        <span class="badge badge-tier-maestro" style="font-size:.9rem;">Rata-rata: {{ number_format($avgRating, 1) }} / 5.0</span>
    @endif
</h2>

@auth
    @if($reviewableOrders->isNotEmpty())
        <div class="card" style="margin-bottom:1.5rem;">
            <h3>Kirim Ulasan Pesanan Selesai</h3>
            @foreach($reviewableOrders as $ro)
                <form action="{{ route('testimonials.store', $ro) }}" method="POST" style="border-top:1px solid var(--border); padding-top:.8rem; margin-top:.8rem;">
                    @csrf
                    <p class="muted" style="margin:0 0 .5rem;">Pesanan: <strong>{{ $ro->order_code }}</strong></p>
                    <div class="grid grid-2">
                        <div class="form-group">
                            <label>Rating (1–5)</label>
                            <input type="number" name="rating" min="1" max="5" value="5" required>
                        </div>
                        <div class="form-group">
                            <label>Komentar</label>
                            <textarea name="comment" required placeholder="Ceritakan pengalaman Anda bersama Bilary Guitar..."></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">Kirim Ulasan</button>
                </form>
            @endforeach
        </div>
    @endif
@endauth

<div class="grid grid-3">
    @forelse($testimonials as $t)
        <div class="card">
            <div style="color:#d97706; font-size:1.05rem;">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</div>
            <p>{{ $t->comment }}</p>
            <div class="muted">
                <strong>{{ $t->user->name }}</strong>
                <span class="badge badge-tier-{{ $t->user->membership_tier }}">{{ $t->user->tierLabel() }}</span>
            </div>
        </div>
    @empty
        <div class="card"><p class="muted">Belum ada testimoni yang tampil publik.</p></div>
    @endforelse
</div>
@endsection
