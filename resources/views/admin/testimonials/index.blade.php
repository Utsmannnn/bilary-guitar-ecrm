@extends('layouts.admin')
@section('title', 'Moderasi Testimoni — Bilary Guitar')

@section('content')
<h2 class="section-title">Moderasi Testimoni &amp; Ulasan</h2>
<p class="muted">Menyetujui (<strong>Approved</strong>) sebuah ulasan akan menampilkannya di halaman publik dan otomatis menambahkan <strong>+5 poin</strong> sekali saja kepada pelanggan.</p>

<div class="table-wrap">
    <table>
        <thead><tr><th>Pelanggan</th><th>Pesanan</th><th>Rating</th><th>Komentar</th><th>Status</th><th>Poin</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($testimonials as $t)
                <tr>
                    <td>{{ $t->user->name }}</td>
                    <td class="muted">{{ $t->order->order_code }}</td>
                    <td style="color:#d97706;">{{ $t->rating }}/5</td>
                    <td>{{ $t->comment }}</td>
                    <td><span class="badge badge-{{ $t->moderation_status }}">{{ strtoupper($t->moderation_status) }}</span></td>
                    <td>{{ $t->point_awarded ? '+5' : '0' }}</td>
                    <td style="white-space:nowrap;">
                        <form action="{{ route('admin.testimonials.moderate', $t) }}" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <input type="hidden" name="moderation_status" value="approved">
                            <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                        </form>
                        <form action="{{ route('admin.testimonials.moderate', $t) }}" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <input type="hidden" name="moderation_status" value="hidden">
                            <button type="submit" class="btn btn-sm btn-danger">Sembunyikan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">Belum ada ulasan masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
