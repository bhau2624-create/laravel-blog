<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    // Các cột được phép gán hàng loạt bằng create(), update()
    protected $fillable = ['title', 'content', 'category_id', 'user_id'];

    // Mỗi bài viết thuộc về một danh mục
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Mỗi bài viết thuộc về một người dùng (tác giả)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}