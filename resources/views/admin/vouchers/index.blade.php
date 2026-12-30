@extends('layouts.admin')
@section('title', 'Kelola Voucher — Bilary Guitar')
@section('body-class', 'admin-vouchers-page')

@section('content')
<h2 class="section-title">Kelola Voucher &amp; Promo Personal</h2>

<div class="card" style="margin-bottom:1.25rem;">
    <h3>Tambah Voucher Baru</h3>
    <form action="{{ route('admin.vouchers.store') }}" method="POST">
        @csrf
        <div class="grid grid-3">
            <div class="form-group"><label>Kode Unik</label><input type="text" name="code" required placeholder="PROMO25"></div>
            <div class="form-group"><label>Judul Promo</label><input type="text" name="title" required placeholder="Diskon Akhir Bulan"></div>
            <div class="form-group">
                <label>Tipe Diskon</label>
                <select name="discount_type" required>
                    <option value="percent">Persen (%)</option>
                    <option value="fixed">Nominal (Rp)</option>
                </select>
            </div>
            <div class="form-group"><label>Nilai Diskon</label><input type="number" name="discount_value" min="1" required></div>
            <div class="form-group"><label>Min. Belanja (Rp)</label><input type="number" name="min_spend" min="0" value="0"></div>
            <div class="form-group">
                <label>Target Tier</label>
                <select name="target_tier" required>
                    <option value="all">Semua Tier</option>
                    <option value="acoustic">Acoustic (Member Baru)</option>
                    <option value="classic">Classic (≥500 poin)</option>
                    <option value="maestro">Maestro (≥1.000 poin)</option>
                </select>
            </div>
            <div class="form-group"><label>Berlaku Sampai</label><input type="date" name="valid_until"></div>
            <div class="form-group"><label>Batas Pemakaian</label><input type="number" name="usage_limit" min="1"></div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Simpan Voucher</button>
    </form>
</div>

<div class="table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Judul</th><th>Potongan</th><th>Tier</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($vouchers as $v)
                <tr>
                    <td><strong>{{ $v->code }}</strong></td>
                    <td>{{ $v->title }}</td>
                    <td>{{ $v->discount_type === 'percent' ? $v->discount_value . '%' : 'Rp' . number_format($v->discount_value, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($v->target_tier) }}</td>
                    <td><span class="badge badge-{{ $v->is_active ? 'approved' : 'hidden' }}">{{ $v->is_active ? 'AKTIF' : 'NONAKTIF' }}</span></td>
                    <td style="white-space:nowrap;">
                        <form action="{{ route('admin.vouchers.toggle', $v) }}" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-light">{{ $v->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                        <form action="{{ route('admin.vouchers.destroy', $v) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus voucher ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada voucher.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
