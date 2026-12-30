@extends('layouts.admin')
@section('title', 'Kelola Produk & Stok — Bilary Guitar')
@section('body-class', 'admin-products-page')

@section('content')
<div class="section-title">
    <span>Kelola Produk, Stok &amp; Soundcheck</span>
    <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary">+ Tambah Produk</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Tipe / Lini</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Mitra Pengrajin</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                <tr>
                    <td>
                        <strong>{{ $p->name }}</strong>
                        @if($p->is_bundle_item)<span class="badge badge-approved">Bundel</span>@endif
                        <div class="muted">{{ $p->wood_spec }}</div>
                    </td>
                    <td>{{ strtoupper($p->type) }} {{ $p->series_line ? '· ' . strtoupper($p->series_line) : '' }}</td>
                    <td>
                        Rp{{ number_format($p->price, 0, ',', '.') }}
                        @if(str_contains((string) $p->description, 'Harga awal simulasi'))
                            <div class="catalog-demo-price" role="note">Harga simulasi</div>
                        @endif
                    </td>
                    <td><span class="badge badge-{{ $p->stock_status === 'ready_stock' ? 'ready' : $p->stock_status }}">{{ $p->stockLabel() }}</span> ({{ $p->stock_qty }})</td>
                    <td class="muted">{{ $p->artisan_source ?? '-' }}</td>
                    <td style="white-space:nowrap;">
                        <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-light">Edit</a>
                        <form action="{{ route('admin.products.destroy', $p) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus produk ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
