<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Laptop Gaming',
                'slug' => 'laptop-gaming',
                'description' => 'Laptop chuyên game với hiệu năng mạnh mẽ',
                'is_active' => true,
            ],
            [
                'name' => 'Laptop Văn Phòng',
                'slug' => 'laptop-van-phong',
                'description' => 'Laptop phù hợp cho công việc văn phòng',
                'is_active' => true,
            ],
            [
                'name' => 'Laptop Đồ Họa',
                'slug' => 'laptop-do-hoa',
                'description' => 'Laptop cho thiết kế đồ họa và sáng tạo nội dung',
                'is_active' => true,
            ],
            [
                'name' => 'Laptop Mỏng Nhẹ',
                'slug' => 'laptop-mong-nhe',
                'description' => 'Laptop siêu mỏng nhẹ, dễ dàng di chuyển',
                'is_active' => true,
            ],
            [
                'name' => 'RAM',
                'slug' => 'ram',
                'description' => 'Bộ nhớ RAM cho laptop',
                'is_active' => true,
            ],
            [
                'name' => 'SSD',
                'slug' => 'ssd',
                'description' => 'Ổ cứng SSD tốc độ cao',
                'is_active' => true,
            ],
            [
                'name' => 'Phụ Kiện',
                'slug' => 'phu-kien',
                'description' => 'Phụ kiện laptop: chuột, bàn phím, túi xách...',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        echo "✓ Categories seeded successfully!\n";
    }
}
