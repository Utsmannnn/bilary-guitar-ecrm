@extends('layouts.app')
@section('title', 'Login — Bilary Guitar')

@section('content')
<div class="card" style="max-width:440px; margin:1.8rem auto;">
    <h2>Masuk ke Akun</h2>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group checkbox-row">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember" style="margin:0;">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
    </form>
    <p class="muted" style="margin-top:.9rem; text-align:center;">Belum punya akun? <a href="{{ route('register') }}">Daftar Member (+5 Poin)</a></p>
    <div class="alert alert-info" style="margin-top:1rem; font-size:.82rem;">
        <strong>Akun Demo (hasil DatabaseSeeder):</strong><br>
        Owner: <code>owner@bilaryguitar.test</code> / <code>password123</code><br>
        Admin: <code>admin@bilaryguitar.test</code> / <code>password123</code><br>
        Pelanggan: <code>pelanggan@bilaryguitar.test</code> / <code>password123</code>
    </div>
</div>
@endsection
