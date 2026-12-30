@extends('layouts.app')
@section('title', 'Login — Bilary Guitar')
@section('body-class', 'auth-page')

@section('content')
<div class="card auth-card">
    <p class="home-eyebrow">MASUK KE KOMUNITAS</p>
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
        <button type="submit" class="btn btn-primary auth-submit">Login</button>
    </form>
    <p class="muted auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar Member</a></p>
</div>
@endsection
