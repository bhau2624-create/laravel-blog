@extends('layouts.app')

@section('title', 'Sửa bài viết')

@section('content')
    <h2 class="mb-3">Sửa bài viết</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('posts.update', $post) }}" method="POST">
                @csrf
                {{-- Form HTML chỉ hỗ trợ GET/POST; @method('PUT') sinh ô ẩn _method=PUT --}}
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                    {{-- old('title', $post->title): ưu tiên dữ liệu vừa nhập, nếu chưa có thì lấy dữ liệu cũ --}}
                    <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}"
                           class="form-control @error('title') is-invalid @enderror">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">Danh mục <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Nội dung <span class="text-danger">*</span></label>
                    <textarea name="content" id="content" rows="6"
                              class="form-control @error('content') is-invalid @enderror">{{ old('content', $post->content) }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Cập nhật</button>
                <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
@endsection