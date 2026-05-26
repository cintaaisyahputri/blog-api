@extends('layouts.vintage')

@section('title', 'Masuk')

@section('content')
    <div style="max-width: 400px; margin: 3rem auto;">
        <div class="vintage-card" style="padding: 2rem;">
            <h1 style="text-align: center; border: none;">Masuk</h1>
            <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
                Silakan masuk untuk mengakses arsip
            </p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <small style="color: #8b4513;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-dark" style="width: 100%;">Masuk</button>
            </form>

            <p style="text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted);">
                Belum punya akun? <a href="{{ route('register') }}" style="color: var(--khaki-beige);">Daftar</a>
            </p>
        </div>
    </div>
@endsection