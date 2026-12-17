<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    // Các cột được phép gán hàng loạt bằng create(), update()
    protected $fillable = ['name'];

    // Một danh mục có nhiều bài viết
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}