<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class TestProductSeeder extends Seeder
{
    public function run()
    {
        $categories = [1, 2, 3, 4];
        $brands = [1, 2, 3, 4, 5, 6, 7, 8];
        
        for ($i = 1; $i <= 30; $i++) {
            Product::create([
                'category_id' => $categories[array_rand($categories)],
                'brand_id' => $brands[array_rand($brands)],
                'name' => 'Laptop Test ' . $i,
                'slug' => 'laptop-test-' . $i,
                'sku' => 'TEST-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'description' => 'Mô tả sản phẩm test số ' . $i . '. Laptop hiệu năng cao, phù hợp cho công việc và giải trí.',
                'cpu' => 'Intel Core i' . rand(5, 7) . '-' . rand(10, 12) . 'xxxH',
                'ram' => rand(8, 32) . 'GB DDR4',
                'storage' => rand(256, 1024) . 'GB SSD',
                'screen_size' => '15.6 inch FHD',
                'graphics_card' => rand(0, 1) ? 'Intel UHD Graphics' : 'NVIDIA GTX 1650',
                'operating_system' => 'Windows 11',
                'color' => ['Bạc', 'Đen', 'Xám'][array_rand(['Bạc', 'Đen', 'Xám'])],
                'price' => rand(15, 50) * 1000000,
                'sale_price' => rand(0, 1) ? rand(12, 45) * 1000000 : null,
                'stock' => rand(10, 50),
                'warranty' => rand(12, 36) . ' tháng',
                'is_active' => true,
                'is_featured' => rand(0, 1),
                'is_new' => rand(0, 1),
            ]);
        }

        $this->command->info('✓ Created 30 test products successfully!');
    }
}
