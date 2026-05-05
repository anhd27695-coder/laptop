<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;

class AccessoriesSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create Accessories category
        $category = Category::firstOrCreate(
            ['slug' => 'phu-kien'],
            [
                'name' => 'Phụ kiện',
                'description' => 'Phụ kiện laptop và máy tính',
            ]
        );

        // Get some brands
        $brands = Brand::all();
        if ($brands->isEmpty()) {
            $brands = collect([Brand::create(['name' => 'Generic', 'slug' => 'generic'])]);
        }

        $accessories = [
            [
                'name' => 'Chuột Gaming Logitech G502 HERO',
                'price' => 1290000,
                'compare_price' => 1590000,
                'stock' => 50,
                'description' => 'Chuột gaming chuyên nghiệp với 11 nút lập trình được, cảm biến HERO 25K DPI',
            ],
            [
                'name' => 'Bàn phím cơ Keychron K2',
                'price' => 2190000,
                'compare_price' => 2590000,
                'stock' => 30,
                'description' => 'Bàn phím cơ không dây, hot-swap, tương thích Mac và Windows',
            ],
            [
                'name' => 'Tai nghe Gaming HyperX Cloud II',
                'price' => 1890000,
                'compare_price' => 2290000,
                'stock' => 40,
                'description' => 'Tai nghe gaming 7.1 surround sound, mic khử ồn',
            ],
            [
                'name' => 'Balo Laptop 15.6 inch',
                'price' => 450000,
                'compare_price' => 650000,
                'stock' => 100,
                'description' => 'Balo laptop chống sốc, nhiều ngăn, chống nước',
            ],
            [
                'name' => 'Đế tản nhiệt laptop Cooling Pad',
                'price' => 350000,
                'compare_price' => 500000,
                'stock' => 60,
                'description' => 'Đế tản nhiệt 4 quạt, điều chỉnh độ cao, LED RGB',
            ],
            [
                'name' => 'Hub USB-C 7 in 1',
                'price' => 590000,
                'compare_price' => 790000,
                'stock' => 45,
                'description' => 'Hub đa năng: HDMI 4K, USB 3.0, SD/TF card reader, USB-C PD',
            ],
            [
                'name' => 'Webcam Full HD 1080p',
                'price' => 890000,
                'compare_price' => 1190000,
                'stock' => 35,
                'description' => 'Webcam 1080p 30fps, mic tích hợp, tự động lấy nét',
            ],
            [
                'name' => 'Cáp USB-C to HDMI 4K',
                'price' => 290000,
                'compare_price' => 390000,
                'stock' => 80,
                'description' => 'Cáp chuyển đổi USB-C sang HDMI, hỗ trợ 4K@60Hz',
            ],
            [
                'name' => 'Sạc Laptop 65W USB-C',
                'price' => 590000,
                'compare_price' => 790000,
                'stock' => 55,
                'description' => 'Sạc nhanh 65W, tương thích đa thiết bị, an toàn',
            ],
            [
                'name' => 'Lót chuột Gaming XXL',
                'price' => 190000,
                'compare_price' => 290000,
                'stock' => 120,
                'description' => 'Lót chuột siêu lớn 90x40cm, chống nước, viền khâu chắc chắn',
            ],
        ];

        foreach ($accessories as $accessory) {
            Product::create([
                'name' => $accessory['name'],
                'slug' => Str::slug($accessory['name']),
                'description' => $accessory['description'],
                'price' => $accessory['compare_price'], // Giá gốc
                'sale_price' => $accessory['price'], // Giá sale
                'stock' => $accessory['stock'],
                'category_id' => $category->id,
                'brand_id' => $brands->random()->id,
                'is_active' => true,
                'sku' => 'ACC-' . strtoupper(Str::random(6)),
            ]);
        }

        $this->command->info('✅ Created ' . count($accessories) . ' accessories!');
    }
}
