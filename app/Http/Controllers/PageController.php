<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PageController extends Controller
{
    // Hiển thị trang giới thiệu: truyền dữ liệu bằng mảng
    public function about()
    {
        return view('about', [
            'course' => 'MH31 - Xây dựng website bằng phần mềm mã nguồn mở',
            'school' => 'Trường Cao đẳng nghề Bách khoa Hà Nội',
            'technologies' => ['PHP 8.2', 'Laravel 12', 'MySQL', 'Bootstrap 5', 'Git/GitHub'],
        ]);
    }

    // Hiển thị danh sách bài viết lấy từ cơ sở dữ liệu
    public function posts()
    {
        // with('category'): nạp sẵn danh mục của tất cả bài viết bằng 1 câu truy vấn
        // latest(): sắp xếp bài mới nhất lên đầu (theo created_at giảm dần)
        $posts = Post::with('category')->latest()->get();

        return view('pages.posts', compact('posts'));
    }
}