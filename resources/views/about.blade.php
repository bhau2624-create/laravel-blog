@extends('layouts.app')

@section('title', 'Giới thiệu')

@section('content')
    <h2 class="mb-3">Giới thiệu</h2>
    <div class="card shadow-sm">
        <div class="card-body">
            <p><strong>Môn học:</strong> {{ $course }}</p>
            <p><strong>Đơn vị:</strong> {{ $school }}</p>
            <p class="mb-2"><strong>Công nghệ sử dụng:</strong></p>
            @foreach ($technologies as $technology)
                <span class="badge text-bg-success fs-6 me-1">{{ $technology }}</span>
            @endforeach
        </div>
    </div>
@endsection