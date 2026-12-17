<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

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
     * Lưu bài viết mới (tạm thời chưa kiểm tra dữ liệu)
     */
    public function store(Request $request)
    {
        Post::create($request->only(['title', 'content', 'category_id']));

        return redirect()->route('posts.index');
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
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}