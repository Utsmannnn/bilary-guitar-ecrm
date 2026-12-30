@extends('layouts.admin')
@section('title', 'Tiket Pengaduan — Bilary Guitar')
@section('body-class', 'admin-complaints-page')

@section('content')
<h2 class="section-title">Kelola Tiket Pengaduan Pelanggan</h2>

@forelse($complaints as $c)
    <div class="card" style="margin-bottom:1rem;">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:.5rem;">
            <div>
                <strong>{{ $c->ticket_code }}</strong> · {{ $c->user->name }} ({{ $c->user->email }})
                <div class="muted">{{ $c->categoryLabel() }} @if($c->order)· Pesanan: {{ $c->order->order_code }}@endif · {{ $c->created_at?->format('d M Y H:i') }}</div>
            </div>
            <span class="badge badge-{{ $c->status }}">{{ strtoupper($c->status) }}</span>
        </div>
        <p style="margin:.6rem 0;"><strong>{{ $c->title }}:</strong> {{ $c->message }}</p>
        @if($c->photo_proof)
            <p><a href="{{ asset('storage/' . $c->photo_proof) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-light">Lihat Foto Bukti</a></p>
        @endif

        <form action="{{ route('admin.complaints.update', $c) }}" method="POST" style="margin-top:.7rem;">
            @csrf @method('PATCH')
            <div class="grid grid-2" style="align-items:start;">
                <div class="form-group">
                    <label>Status Tiket</label>
                    <select name="status" required>
                        <option value="open" @selected($c->status === 'open')>Open</option>
                        <option value="diproses" @selected($c->status === 'diproses')>Diproses</option>
                        <option value="selesai" @selected($c->status === 'selesai')>Selesai</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggapan / Solusi Garansi</label>
                    <textarea name="admin_response" placeholder="Tulis hasil tindak lanjut untuk pelanggan...">{{ $c->admin_response }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-sm btn-primary">Simpan &amp; Kirim Email Notifikasi</button>
        </form>
    </div>
@empty
    <div class="card"><p class="muted">Belum ada tiket pengaduan.</p></div>
@endforelse
@endsection
