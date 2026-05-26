@extends('layouts.vintage')

@section('title', 'Tulisan Baru')

@section('content')
    <h1>Tulisan Baru</h1>

    <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data" class="vintage-card">
        @csrf

        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="Tulis judul di sini..." required>
        </div>

        <div class="form-group">
            <label>Isi</label>
            <textarea name="description" placeholder="Tulis isi tulisan..." required>{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar Sampul</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <div class="text-right">
            <a href="{{ route('blogs.index') }}" class="btn">Batal</a>
            <button type="submit" class="btn btn-dark">Simpan ke Arsip</button>
        </div>
    </form>
@endsection