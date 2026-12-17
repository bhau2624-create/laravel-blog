<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Định nghĩa dữ liệu mẫu cho một bài viết
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $actions = ['Hướng dẫn', 'Tìm hiểu', 'Kinh nghiệm học', 'Mẹo hay khi dùng', 'Thực hành', 'Những lỗi thường gặp với'];
        $topics = ['Laravel', 'PHP 8', 'MySQL', 'Git và GitHub', 'Composer', 'Bootstrap 5', 'Eloquent ORM', 'Blade Template', 'RESTful API', 'VS Code'];
        $endings = ['cho người mới bắt đầu', 'qua ví dụ thực tế', 'trong 30 phút', 'từ A đến Z', 'dành cho sinh viên', 'trong dự án nhóm'];

        $sentences = [
            'Bài viết này trình bày các bước thực hiện một cách chi tiết, dễ hiểu.',
            'Sinh viên nên thực hành song song khi đọc để ghi nhớ lâu hơn.',
            'Mỗi ví dụ đều có mã nguồn đầy đủ và kết quả chạy chương trình.',
            'Phần mềm mã nguồn mở giúp tiết kiệm chi phí và có cộng đồng hỗ trợ lớn.',
            'Hãy đọc tài liệu chính thức khi gặp lỗi trước khi tìm kiếm trên mạng.',
            'Cuối bài là các câu hỏi ôn tập giúp củng cố kiến thức.',
            'Việc đặt tên biến, tên hàm rõ nghĩa giúp mã nguồn dễ bảo trì.',
            'Nên commit thường xuyên với thông điệp ngắn gọn, rõ ràng.',
        ];

        return [
            'title' => fake()->randomElement($actions) . ' ' . fake()->randomElement($topics) . ' ' . fake()->randomElement($endings),
            'content' => implode(' ', fake()->randomElements($sentences, 4)) . "\n\n" . implode(' ', fake()->randomElements($sentences, 3)),
            // Lấy ngẫu nhiên id của một danh mục đã có trong CSDL
            'category_id' => Category::inRandomOrder()->value('id'),
            'user_id' => null,
            'created_at' => fake()->dateTimeBetween('-3 months', 'now'),
        ];
    }
}