@extends('layouts.vintage')

@section('title', 'Daftar')

@section('content')
    <div style="max-width: 400px; margin: 3rem auto;">
        <div class="vintage-card" style="padding: 2rem;">
            <h1 style="text-align: center; border: none;">Daftar</h1>
            <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
                Buat akun baru untuk mulai menulis
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <small style="color: #8b4513;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-dark" style="width: 100%;">Daftar</button>
            </form>

            <p style="text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted);">
                Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--khaki-beige);">Masuk</a>
            </p>
        </div>
    </div>
@endsection