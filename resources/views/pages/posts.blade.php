@extends('layouts.app')

@section('title', 'Bài viết')

@section('content')
    <h2 class="mb-3">Danh sách bài viết</h2>

    @if (count($posts) > 0)
        <p class="text-secondary">Có tổng cộng {{ count($posts) }} bài viết.</p>
    @endif

    <div class="row g-3">
        @forelse ($posts as $post)
            <div class="col-md-6">
                <div class="card h-100 post-card">
                    <div class="card-body">
                        <span class="badge text-bg-info mb-2">{{ $post->category->name }}</span>
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text">{{ \Illuminate\Support\Str::limit($post->content, 120) }}</p>
                    </div>
                    <div class="card-footer small text-secondary">
                        Mã bài: {{ $post->id }} | Ngày đăng: {{ $post->created_at->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Chưa có bài viết nào.</div>
            </div>
        @endforelse
    </div>
@endsection