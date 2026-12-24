@extends('layouts.app')
@section('title', 'Daftar Member — Bilary Guitar')

@section('content')
<div class="card" style="max-width:490px; margin:1.5rem auto;">
    <h2>Daftar Member Baru</h2>
    <p class="muted">Dapatkan <strong>+5 poin awal</strong>, tier <strong>Acoustic</strong> (gratis setup setiap pembelian gitar), dan akses voucher <strong>NEWMEMBER20</strong> (diskon 20%).</p>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label for="phone_wa">Nomor WhatsApp</label>
            <input type="text" id="phone_wa" name="phone_wa" value="{{ old('phone_wa') }}" placeholder="0812xxxxxxxx" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="password">Kata Sandi (min. 8 karakter)</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <div class="form-group">
            <label for="referral_code_input">Kode Referral (opsional)</label>
            <input type="text" id="referral_code_input" name="referral_code_input" value="{{ old('referral_code_input') }}" placeholder="Contoh: BG123ABC">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Daftar Sekarang</button>
    </form>
    <p class="muted" style="margin-top:.9rem; text-align:center;">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
</div>
@endsection
