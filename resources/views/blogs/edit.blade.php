@extends('layouts.vintage')

@section('title', 'Sunting: ' . $blog->title)

@section('content')
    <h1>Sunting Tulisan</h1>

    <form action="{{ route('blogs.update', $blog) }}" method="POST" enctype="multipart/form-data" class="vintage-card">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="title" value="{{ old('title', $blog->title) }}" required>
        </div>

        <div class="form-group">
            <label>Isi</label>
            <textarea name="description" required>{{ old('description', $blog->description) }}</textarea>
        </div>

        @if($blog->image)
            <div class="form-group">
                <label>Gambar Saat Ini</label>
                <img src="{{ asset('storage/' . $blog->image) }}" alt="Current" class="preview">
            </div>
        @endif

        <div class="form-group">
            <label>Ganti Gambar (opsional)</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <div class="text-right">
            <a href="{{ route('blogs.index') }}" class="btn">Batal</a>
            <button type="submit" class="btn btn-dark">Perbarui</button>
        </div>
    </form>
@endsection