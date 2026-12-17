@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <nav class="mb-3">
        <a href="{{ route('posts.index') }}" class="text-decoration-none">&larr; Danh sách bài viết</a>
    </nav>

    <article class="card shadow-sm">
        <div class="card-body p-4">
            <span class="badge text-bg-info mb-2">{{ $post->category->name }}</span>
            <h2 class="card-title">{{ $post->title }}</h2>
            <p class="text-secondary small">Ngày đăng: {{ $post->created_at->format('d/m/Y H:i') }}</p>
            <hr>
            <div class="post-content">{{ $post->content }}</div>
        </div>
    </article>
@endsection