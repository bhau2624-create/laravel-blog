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
        <div class="card-footer bg-white">
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning btn-sm">Sửa</a>
            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </div>
    </article>
@endsection