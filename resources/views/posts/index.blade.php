@extends('layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Danh sách bài viết</h2>
        <a href="{{ route('posts.create') }}" class="btn btn-success">+ Thêm bài viết</a>
    </div>

    <div class="card shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px">STT</th>
                    <th>Tiêu đề</th>
                    <th style="width: 190px">Danh mục</th>
                    <th style="width: 130px">Ngày đăng</th>
                    <th style="width: 140px">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>{{ $posts->firstItem() + $loop->index }}</td>
                        <td>
                            <a href="{{ route('posts.show', $post) }}" class="text-decoration-none">{{ $post->title }}</a>
                        </td>
                        <td><span class="badge text-bg-info">{{ $post->category->name }}</span></td>
                        <td>{{ $post->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning btn-sm">Sửa</a>
                            {{-- Form xóa: gửi POST kèm _method=DELETE; confirm() hỏi lại trước khi gửi --}}
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">Chưa có bài viết nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $posts->links() }}
    </div>
@endsection