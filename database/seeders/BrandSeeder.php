<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run()
    {
        $brands = [
            ['name' => 'Dell', 'slug' => 'dell', 'description' => 'Thương hiệu laptop hàng đầu thế giới', 'is_active' => true],
            ['name' => 'HP', 'slug' => 'hp', 'description' => 'Hewlett-Packard - Laptop chất lượng cao', 'is_active' => true],
            ['name' => 'Asus', 'slug' => 'asus', 'description' => 'Laptop gaming và văn phòng uy tín', 'is_active' => true],
            ['name' => 'Lenovo', 'slug' => 'lenovo', 'description' => 'Thương hiệu laptop tin cậy', 'is_active' => true],
            ['name' => 'Acer', 'slug' => 'acer', 'description' => 'Laptop giá tốt, hiệu năng cao', 'is_active' => true],
            ['name' => 'MSI', 'slug' => 'msi', 'description' => 'Chuyên laptop gaming cao cấp', 'is_active' => true],
            ['name' => 'Apple', 'slug' => 'apple', 'description' => 'MacBook - Đỉnh cao công nghệ', 'is_active' => true],
            ['name' => 'LG', 'slug' => 'lg', 'description' => 'Laptop mỏng nhẹ, thiết kế đẹp', 'is_active' => true],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }

        echo "✓ Brands seeded successfully!\n";
    }
}
