<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tạo bảng posts (bài viết)
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            // Khóa ngoại category_id tham chiếu cột id của bảng categories
            $table->foreignId('category_id')->constrained();
            // Khóa ngoại user_id cho phép NULL, sẽ gán giá trị khi học đăng nhập ở Bài 6
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Xóa bảng posts khi rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};