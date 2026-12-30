@extends('layouts.app')
@section('title', 'Pengaduan & Tiket Keluhan — Bilary Guitar')
@section('body-class', 'complaints-page')

@section('content')
<div class="grid grid-2" style="align-items:start;">
    <div class="card">
        <h3>Kirim Tiket Pengaduan Baru</h3>
        <form action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="order_id">Pesanan Terkait (opsional)</label>
                <select id="order_id" name="order_id">
                    <option value="">-- Pilih Pesanan --</option>
                    @foreach($orders as $o)
                        <option value="{{ $o->id }}">{{ $o->order_code }} ({{ strtoupper($o->order_status) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="category">Kategori Keluhan</label>
                <select id="category" name="category" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="title">Judul Keluhan</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required>
            </div>
            <div class="form-group">
                <label for="message">Detail Keluhan</label>
                <textarea id="message" name="message" required placeholder="Jelaskan kendala secara rinci...">{{ old('message') }}</textarea>
            </div>
            <div class="form-group">
                <label for="photo_proof">Foto Bukti (opsional, JPG/PNG/WEBP maks. 2MB)</label>
                <input type="file" id="photo_proof" name="photo_proof" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Kirim Tiket</button>
        </form>
    </div>

    <div class="card">
        <h3>Riwayat Tiket Saya</h3>
        @forelse($complaints as $c)
            <div style="border-bottom:1px solid var(--border); padding:.75rem 0;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:.5rem;">
                    <strong>{{ $c->ticket_code }}</strong>
                    <span class="badge badge-{{ $c->status }}">{{ strtoupper($c->status) }}</span>
                </div>
                <div class="muted">{{ $c->categoryLabel() }} · {{ $c->created_at?->format('d M Y H:i') }}</div>
                <p style="margin:.35rem 0;"><strong>{{ $c->title }}</strong> — {{ $c->message }}</p>
                @if($c->admin_response)
                    <div class="alert alert-success" style="padding:.5rem .7rem; margin:.35rem 0 0;">
                        <strong>Tanggapan Admin:</strong> {{ $c->admin_response }}
                    </div>
                @endif
            </div>
        @empty
            <p class="muted">Belum ada tiket pengaduan.</p>
        @endforelse
    </div>
</div>
@endsection
