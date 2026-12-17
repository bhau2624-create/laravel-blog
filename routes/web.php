<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [PageController::class, 'about'])->name('about');

// Một dòng sinh đủ 7 route CRUD cho bài viết: posts.index, posts.create, posts.store,
// posts.show, posts.edit, posts.update, posts.destroy
Route::resource('posts', PostController::class);