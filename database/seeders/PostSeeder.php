<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Sinh 30 bài viết bằng PostFactory
     */
    public function run(): void
    {
        Post::factory()->count(30)->create();
    }
}