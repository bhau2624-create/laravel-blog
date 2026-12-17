@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
        <h1 class="display-6 fw-bold">Chào mừng đến với {{ $siteName }}</h1>
        <p class="fs-5 text-secondary">{{ $slogan }}</p>
        <a href="{{ route('about') }}" class="btn btn-primary">Tìm hiểu thêm</a>
    </div>

    <h4 class="mb-3">Chức năng của website</h4>
    @if (count($features) > 0)
        <ul class="list-group shadow-sm">
            @foreach ($features as $index => $feature)
                <li class="list-group-item">{{ $index + 1 }}. {{ $feature }}</li>
            @endforeach
        </ul>
    @endif
@endsection