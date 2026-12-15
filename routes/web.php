routes/web.php
<?php
 
use Illuminate\Support\Facades\Route;
 
// Route trả về view, đặt tên là home
Route::get('/', function () {
    return view('welcome');
})->name('home');
 
// Route trả về chuỗi văn bản, đặt tên là about
Route::get('/gioi-thieu', function () {
    return 'Website quản lý bài viết - Môn MH31 - Trường Cao đẳng nghề Bách khoa Hà Nội';
})->name('about');
 
// Tham số bắt buộc {id}: chỉ nhận chữ số
Route::get('/user/{id}', function ($id) {
    return 'Thông tin người dùng có mã số: ' . $id;
})->where('id', '[0-9]+')->name('user.show');
 
// Tham số tùy chọn {name?}: phải có giá trị mặc định cho biến $name
Route::get('/hello/{name?}', function ($name = 'bạn') {
    return 'Xin chào ' . $name . '! Chúc bạn học tốt Laravel.';
})->where('name', '[A-Za-z]+')->name('hello');
 
// Sinh đường dẫn từ tên route bằng hàm route()
Route::get('/lien-ket', function () {
    $html = '<h3>Danh sách liên kết sinh bằng hàm route()</h3>';
    $html .= '<p><a href="' . route('home') . '">Trang chủ</a>: ' . route('home') . '</p>';
    $html .= '<p><a href="' . route('about') . '">Giới thiệu</a>: ' . route('about') . '</p>';
    $html .= '<p><a href="' . route('user.show', ['id' => 15]) . '">Người dùng số 15</a>: ' . route('user.show', ['id' => 15]) . '</p>';
    $html .= '<p><a href="' . route('hello', ['name' => 'An']) . '">Chào An</a>: ' . route('hello', ['name' => 'An']) . '</p>';
    return $html;
})->name('links');
