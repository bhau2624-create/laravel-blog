<?php

namespace App\Http\Controllers;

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

    // Hiển thị danh sách bài viết từ mảng dữ liệu mẫu
    public function posts()
    {
        $posts = [
            [
                'id' => 1,
                'title' => 'Giới thiệu framework Laravel',
                'category' => 'Laravel',
                'author' => 'Nguyễn Văn An',
                'created_at' => '02/09/2026',
                'summary' => 'Laravel là framework PHP mã nguồn mở theo mô hình MVC, cú pháp rõ ràng, cộng đồng lớn.',
            ],
            [
                'id' => 2,
                'title' => 'Quản lý thư viện PHP bằng Composer',
                'category' => 'Công cụ',
                'author' => 'Trần Thị Bình',
                'created_at' => '05/09/2026',
                'summary' => 'Composer giúp cài đặt, cập nhật thư viện và tự động nạp lớp cho dự án PHP.',
            ],
            [
                'id' => 3,
                'title' => 'Làm quen với Git và GitHub',
                'category' => 'Công cụ',
                'author' => 'Lê Văn Cường',
                'created_at' => '08/09/2026',
                'summary' => 'Quy trình add, commit, push và làm việc nhóm với branch, Pull Request.',
            ],
            [
                'id' => 4,
                'title' => 'Thiết kế cơ sở dữ liệu cho website tin tức',
                'category' => 'Cơ sở dữ liệu',
                'author' => 'Nguyễn Văn An',
                'created_at' => '12/09/2026',
                'summary' => 'Phân tích các bảng danh mục, bài viết, người dùng và quan hệ giữa chúng.',
            ],
        ];

        return view('pages.posts', compact('posts'));
    }
}