@extends('layouts.admin')
@section('title', 'Kotak Live Chat — Bilary Guitar')
@section('body-class', 'admin-chat-page')

@section('content')
<h2 class="section-title">Kotak Masuk Live Chat Pelanggan</h2>

<div class="grid grid-2" style="grid-template-columns:240px 1fr; align-items:start;">
    <div class="card">
        <h3>Sesi Aktif</h3>
        @forelse($sessions as $sid)
            <a href="{{ route('admin.chat.index', ['session' => $sid]) }}"
               class="btn btn-sm {{ $activeSession === $sid ? 'btn-primary' : 'btn-light' }}"
               style="display:block; margin-bottom:.4rem; text-align:left;">
                {{ \Illuminate\Support\Str::limit($sid, 22) }}
            </a>
        @empty
            <p class="muted">Belum ada percakapan.</p>
        @endforelse
    </div>

    <div class="card">
        <h3>Percakapan: {{ $activeSession ?? '-' }}</h3>
        @if($activeSession)
            <div class="chat-box">
                @foreach($messages as $m)
                    <div class="bubble bubble-{{ $m->sender_type }}">
                        {{ $m->message }}
                        <small>{{ strtoupper($m->sender_type) }} · {{ $m->created_at?->format('d M H:i') }}</small>
                    </div>
                @endforeach
            </div>
            <form action="{{ route('admin.chat.reply') }}" method="POST" style="display:flex; gap:.6rem;">
                @csrf
                <input type="hidden" name="session_id" value="{{ $activeSession }}">
                <input type="text" name="message" placeholder="Tulis balasan admin..." required>
                <button type="submit" class="btn btn-primary">Balas</button>
            </form>
        @else
            <p class="muted">Pilih sesi chat di sebelah kiri.</p>
        @endif
    </div>
</div>
@endsection
