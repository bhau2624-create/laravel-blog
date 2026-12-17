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
                        <span class="badge text-bg-info mb-2">{{ $post['category'] }}</span>
                        <h5 class="card-title">{{ $post['id'] }}. {{ $post['title'] }}</h5>
                        <p class="card-text">{{ $post['summary'] }}</p>
                    </div>
                    <div class="card-footer small text-secondary">
                        Tác giả: {{ $post['author'] }} | Ngày đăng: {{ $post['created_at'] }}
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