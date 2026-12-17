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
}