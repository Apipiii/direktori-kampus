@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-logo">R</div>

        <div class="eyebrow">RUANGKAMPUS / ADMIN</div>
        <h1>Selamat datang.</h1>
        <p class="login-desc">
            Silakan login untuk mengelola data direktori kampus.
        </p>

        @if($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <label>Email Admin</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@kampus.ac.id" required>

            <label>Password</label>
            <div class="password-field">
                <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                <button type="button" id="togglePassword">
                    Lihat
                </button>
            </div>

            <button type="submit" class="primary-button login-button">
                Masuk Dashboard →
            </button>
        </form>

        <a href="{{ route('direktori.index') }}" class="back-home">
            ← Kembali ke Direktori
        </a>
    </div>
</div>
@endsection