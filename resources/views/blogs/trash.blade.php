@extends('layouts.vintage')

@section('title', 'Tong Sampah')

@section('content')
    <div class="flex-between mb-2">
        <h1>Tong Sampah</h1>
        <a href="{{ route('blogs.index') }}" class="btn">&larr; Kembali ke Arsip</a>
    </div>

    @forelse($blogs as $blog)
        <article class="vintage-card" style="opacity: 0.85;">
            <div class="card-title">{{ $blog->title }}</div>
            <div class="card-meta">
                Dihapus {{ $blog->deleted_at->format('d F Y H:i') }} 
                <span style="float:right;" class="slug-text">/{{ $blog->slug }}</span>
            </div>
            <div style="margin-top:1rem;">
                <form action="{{ route('blogs.restore', $blog->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn">Pulihkan</button>
                </form>
                <form action="{{ route('blogs.forceDelete', $blog->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Permanen</button>
                </form>
            </div>
        </article>
    @empty
        <div class="vintage-card" style="text-align:center; padding:3rem;">
            <p style="font-style:italic; color:var(--text-muted);">Tong sampah kosong.</p>
        </div>
    @endforelse

    {{ $blogs->links() }}
@endsection