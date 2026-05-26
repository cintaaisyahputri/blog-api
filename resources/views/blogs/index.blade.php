@extends('layouts.vintage')

@section('title', 'Arsip Blog')

@section('content')
    <div class="flex-between mb-2">
        <h1>Arsip Tulisan</h1>
        <div>
            <a href="{{ route('blogs.trash') }}" class="btn" style="margin-right:0.5rem;">🗑️ Tong Sampah</a>
            <a href="{{ route('blogs.create') }}" class="btn">+ Tulisan Baru</a>
        </div>
    </div>

    <form method="GET" action="{{ route('blogs.index') }}" class="vintage-card" style="padding:1rem; margin-bottom:1.5rem; display:flex; gap:0.5rem;">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari judul atau isi..." style="flex:1;">
        <button type="submit" class="btn">Cari</button>
        @if($search ?? false)
            <a href="{{ route('blogs.index') }}" class="btn">Reset</a>
        @endif
    </form>

    @forelse($blogs as $blog)
        <article class="vintage-card">
            <div class="card-title">{{ $blog->title }}</div>
            <div class="card-meta">
                Oleh {{ $blog->user->name ?? 'Anonim' }} &mdash; {{ $blog->created_at->format('d F Y') }}
                <span style="float:right;" class="slug-text">/{{ $blog->slug }}</span>
            </div>
            <div style="font-size:0.8rem; color:var(--text-muted); font-style:italic; margin-bottom:1rem;">
                ⏱️ {{ $blog->reading_time }} menit baca
            </div>
            <p>{{ Str::limit($blog->description, 150) }}</p>
            <div style="margin-top:1rem;">
                <a href="{{ route('blogs.show', $blog) }}" class="btn">Baca</a>
                <a href="{{ route('blogs.edit', $blog) }}" class="btn">Sunting</a>
                <form action="{{ route('blogs.destroy', $blog) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </div>
        </article>
    @empty
        <div class="vintage-card" style="text-align:center; padding:3rem;">
            <p style="font-style:italic; color:var(--text-muted);">Belum ada tulisan tersimpan.</p>
        </div>
    @endforelse

    @if($blogs->hasPages())
        <div style="margin-top:2rem; text-align:center;">
            {{ $blogs->links() }}
        </div>
    @endif
@endsection