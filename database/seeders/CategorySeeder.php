<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Nạp 5 danh mục cố định
     */
    public function run(): void
    {
        $names = ['Lập trình PHP', 'Laravel', 'Cơ sở dữ liệu', 'Front-end', 'Công cụ lập trình'];

        foreach ($names as $name) {
            Category::create(['name' => $name]);
        }
    }
}