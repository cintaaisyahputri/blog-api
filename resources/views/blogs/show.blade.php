@extends('layouts.vintage')

@section('title', $blog->title)

@section('content')
    <article class="vintage-card" style="padding:2rem;">
        <div class="card-meta" style="text-align:center; border-bottom:none; border-top:1px dashed var(--ash-grey); padding-top:1rem;">
            {{ $blog->created_at->format('d F Y') }} &mdash; oleh {{ $blog->user->name ?? 'Anonim' }}
        </div>

        <h1 style="text-align:center; border:none; margin-top:0.5rem;">{{ $blog->title }}</h1>

        <p style="text-align:center; color:var(--text-muted); font-size:0.85rem; margin-bottom:2rem;">
            ⏱️ Waktu baca: {{ $blog->reading_time }} menit &mdash; {{ str_word_count(strip_tags($blog->description)) }} kata
        </p>
        
        <p class="slug-text" style="text-align:center; margin-bottom:2rem;">/{{ $blog->slug }}</p>

        @if($blog->image)
            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="preview" style="display:block; margin:0 auto 2rem;">
        @endif

        <div style="font-size:1.05rem; line-height:1.9;">
            {!! nl2br(e($blog->description)) !!}
        </div>

        <div style="margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--ash-grey); text-align:center;">
            <a href="{{ route('blogs.index') }}" class="btn">&larr; Kembali ke Arsip</a>
            <a href="{{ route('blogs.edit', $blog) }}" class="btn">Sunting</a>
            <a href="{{ route('blogs.pdf', $blog) }}" class="btn" style="background:var(--khaki-beige); color:var(--ivory); border-color:var(--khaki-beige);">📄 Unduh PDF</a>
        </div>
    </article>
@endsection