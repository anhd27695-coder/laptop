<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class RamProductsSeeder extends Seeder
{
    public function run()
    {
        // Get or create RAM category
        $ramCategory = Category::firstOrCreate(
            ['slug' => 'ram'],
            [
                'name' => 'RAM',
                'description' => 'Bộ nhớ RAM cho laptop và PC',
                'is_active' => true
            ]
        );

        // RAM brands
        $brands = [
            'Corsair' => Brand::firstOrCreate(['slug' => 'corsair'], ['name' => 'Corsair', 'is_active' => true]),
            'Kingston' => Brand::firstOrCreate(['slug' => 'kingston'], ['name' => 'Kingston', 'is_active' => true]),
            'G.Skill' => Brand::firstOrCreate(['slug' => 'gskill'], ['name' => 'G.Skill', 'is_active' => true]),
            'Crucial' => Brand::firstOrCreate(['slug' => 'crucial'], ['name' => 'Crucial', 'is_active' => true]),
        ];

        // RAM products data
        $ramProducts = [
            [
                'name' => 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz',
                'brand' => 'Corsair',
                'price' => 1890000,
                'sale_price' => 1690000,
                'discount_percent' => 11,
                'description' => 'RAM Corsair Vengeance RGB Pro với đèn LED RGB động, tản nhiệt nhôm cao cấp, tốc độ 3200MHz cho hiệu suất vượt trội.',
                'ram' => '16GB (2x8GB)',
                'storage' => 'DDR4 3200MHz',
                'stock' => 25,
            ],
            [
                'name' => 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB',
                'brand' => 'Kingston',
                'price' => 3290000,
                'sale_price' => 2990000,
                'discount_percent' => 9,
                'description' => 'Kingston Fury Beast DDR4 RGB với hiệu suất cao, đèn LED RGB tùy chỉnh, tương thích Intel XMP và AMD Ryzen.',
                'ram' => '32GB (2x16GB)',
                'storage' => 'DDR4 3600MHz',
                'stock' => 18,
            ],
            [
                'name' => 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz',
                'brand' => 'G.Skill',
                'price' => 5490000,
                'sale_price' => 4990000,
                'discount_percent' => 9,
                'description' => 'RAM DDR5 thế hệ mới nhất từ G.Skill với tốc độ 6000MHz, đèn LED RGB đa vùng, tản nhiệt nhôm cao cấp.',
                'ram' => '32GB (2x16GB)',
                'storage' => 'DDR5 6000MHz',
                'stock' => 12,
            ],
            [
                'name' => 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz',
                'brand' => 'Crucial',
                'price' => 1590000,
                'sale_price' => null,
                'discount_percent' => 0,
                'description' => 'RAM Crucial Ballistix hiệu suất cao, thiết kế tản nhiệt tối ưu, tương thích tốt với các nền tảng AMD và Intel.',
                'ram' => '16GB (2x8GB)',
                'storage' => 'DDR4 3200MHz',
                'stock' => 30,
            ],
            [
                'name' => 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM',
                'brand' => 'Kingston',
                'price' => 2990000,
                'sale_price' => 2690000,
                'discount_percent' => 10,
                'description' => 'RAM laptop Kingston Fury Impact DDR4 SODIMM, hiệu suất cao cho gaming laptop và workstation, plug-and-play.',
                'ram' => '32GB (2x16GB)',
                'storage' => 'DDR4 3200MHz SODIMM',
                'stock' => 20,
            ],
        ];

        // Create products
        foreach ($ramProducts as $productData) {
            $brand = $brands[$productData['brand']];
            
            Product::create([
                'category_id' => $ramCategory->id,
                'brand_id' => $brand->id,
                'name' => $productData['name'],
                'slug' => \Illuminate\Support\Str::slug($productData['name']),
                'sku' => 'RAM-' . strtoupper(substr($brand->slug, 0, 3)) . '-' . rand(1000, 9999),
                'description' => $productData['description'],
                'price' => $productData['price'],
                'sale_price' => $productData['sale_price'],
                'discount_percent' => $productData['discount_percent'],
                'stock' => $productData['stock'],
                'ram' => $productData['ram'],
                'storage' => $productData['storage'],
                'is_active' => true,
                'is_featured' => rand(0, 1) == 1,
                'is_new' => rand(0, 1) == 1,
            ]);
        }

        $this->command->info('✅ Created 5 RAM products successfully!');
    }
}
