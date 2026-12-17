<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Hiển thị danh sách bài viết, 10 bài mỗi trang
     */
    public function index()
    {
        $posts = Post::with('category')->latest()->paginate(10);

        return view('posts.index', compact('posts'));
    }

    /**
     * Hiển thị form thêm bài viết
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('posts.create', compact('categories'));
    }

    /**
     * Lưu bài viết mới sau khi dữ liệu đã được StorePostRequest kiểm tra
     */
    public function store(StorePostRequest $request)
    {
        Post::create($request->validated());

        return redirect()->route('posts.index')
            ->with('success', 'Thêm bài viết thành công!');
    }

    /**
     * Hiển thị chi tiết bài viết
     * Route model binding: Laravel tự tìm Post theo {post} trên URL, không có thì trả về 404
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Hiển thị form sửa bài viết, điền sẵn dữ liệu cũ
     */
    public function edit(Post $post)
    {
        $categories = Category::orderBy('name')->get();

        return view('posts.edit', compact('post', 'categories'));
    }

    /**
     * Cập nhật bài viết sau khi dữ liệu đã được UpdatePostRequest kiểm tra
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update($request->validated());

        return redirect()->route('posts.show', $post)
            ->with('success', 'Cập nhật bài viết thành công!');
    }

    /**
     * Xóa bài viết
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Đã xóa bài viết "' . $post->title . '".');
    }
}