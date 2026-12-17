<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Trang chủ, trang giới thiệu và trang bài viết do controller xử lý
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [PageController::class, 'about'])->name('about');
Route::get('/bai-viet', [PageController::class, 'posts'])->name('posts');

// Các route thực hành ở Bài 1
Route::get('/user/{id}', function ($id) {
    return 'Thông tin người dùng có mã số: ' . $id;
})->where('id', '[0-9]+')->name('user.show');

Route::get('/hello/{name?}', function ($name = 'bạn') {
    return 'Xin chào ' . $name . '! Chúc bạn học tốt Laravel.';
})->where('name', '[A-Za-z]+')->name('hello');