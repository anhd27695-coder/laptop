<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class SsdProductsSeeder extends Seeder
{
    public function run()
    {
        // Get or create SSD category
        $ssdCategory = Category::firstOrCreate(
            ['slug' => 'ssd'],
            [
                'name' => 'SSD',
                'description' => 'Ổ cứng SSD tốc độ cao',
                'is_active' => true
            ]
        );

        // SSD brands
        $brands = [
            'Samsung' => Brand::firstOrCreate(['slug' => 'samsung'], ['name' => 'Samsung', 'is_active' => true]),
            'WD' => Brand::firstOrCreate(['slug' => 'western-digital'], ['name' => 'Western Digital', 'is_active' => true]),
            'Kingston' => Brand::firstOrCreate(['slug' => 'kingston'], ['name' => 'Kingston', 'is_active' => true]),
            'Crucial' => Brand::firstOrCreate(['slug' => 'crucial'], ['name' => 'Crucial', 'is_active' => true]),
            'Seagate' => Brand::firstOrCreate(['slug' => 'seagate'], ['name' => 'Seagate', 'is_active' => true]),
        ];

        // SSD products data
        $ssdProducts = [
            [
                'name' => 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0',
                'brand' => 'Samsung',
                'price' => 3290000,
                'sale_price' => 2890000,
                'discount_percent' => 12,
                'description' => 'SSD Samsung 980 PRO với tốc độ đọc/ghi lên đến 7000/5000 MB/s, công nghệ V-NAND, hỗ trợ PCIe Gen 4.0 cho hiệu suất tối đa.',
                'storage' => '1TB NVMe M.2',
                'cpu' => 'PCIe Gen 4.0 x4',
                'stock' => 30,
            ],
            [
                'name' => 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0',
                'brand' => 'WD',
                'price' => 5990000,
                'sale_price' => 5490000,
                'discount_percent' => 8,
                'description' => 'WD Black SN850X gaming SSD với tốc độ cực nhanh 7300 MB/s, tản nhiệt tích hợp, tối ưu cho gaming và content creation.',
                'storage' => '2TB NVMe M.2',
                'cpu' => 'PCIe Gen 4.0 x4',
                'stock' => 20,
            ],
            [
                'name' => 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0',
                'brand' => 'Kingston',
                'price' => 1190000,
                'sale_price' => 990000,
                'discount_percent' => 17,
                'description' => 'SSD Kingston NV2 giá rẻ với hiệu suất tốt, tốc độ đọc/ghi 3500/2100 MB/s, phù hợp nâng cấp laptop và PC.',
                'storage' => '500GB NVMe M.2',
                'cpu' => 'PCIe Gen 4.0 x4',
                'stock' => 45,
            ],
            [
                'name' => 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0',
                'brand' => 'Crucial',
                'price' => 2290000,
                'sale_price' => null,
                'discount_percent' => 0,
                'description' => 'Crucial P3 Plus với tốc độ đọc lên đến 5000 MB/s, công nghệ Micron 3D NAND, tiết kiệm năng lượng cho laptop.',
                'storage' => '1TB NVMe M.2',
                'cpu' => 'PCIe Gen 4.0 x4',
                'stock' => 35,
            ],
            [
                'name' => 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0',
                'brand' => 'Seagate',
                'price' => 6490000,
                'sale_price' => 5990000,
                'discount_percent' => 8,
                'description' => 'Seagate FireCuda 530 gaming SSD tốc độ 7300/6900 MB/s, tản nhiệt cao cấp, bảo hành 5 năm, lý tưởng cho PS5 và gaming PC.',
                'storage' => '2TB NVMe M.2',
                'cpu' => 'PCIe Gen 4.0 x4',
                'stock' => 15,
            ],
        ];

        // Create products
        foreach ($ssdProducts as $productData) {
            $brand = $brands[$productData['brand']];
            
            Product::create([
                'category_id' => $ssdCategory->id,
                'brand_id' => $brand->id,
                'name' => $productData['name'],
                'slug' => \Illuminate\Support\Str::slug($productData['name']),
                'sku' => 'SSD-' . strtoupper(substr($brand->slug, 0, 3)) . '-' . rand(1000, 9999),
                'description' => $productData['description'],
                'price' => $productData['price'],
                'sale_price' => $productData['sale_price'],
                'discount_percent' => $productData['discount_percent'],
                'stock' => $productData['stock'],
                'storage' => $productData['storage'],
                'cpu' => $productData['cpu'],
                'is_active' => true,
                'is_featured' => rand(0, 1) == 1,
                'is_new' => rand(0, 1) == 1,
            ]);
        }

        $this->command->info('✅ Created 5 SSD products successfully!');
    }
}
