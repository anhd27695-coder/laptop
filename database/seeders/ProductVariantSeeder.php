<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantImage;

class ProductVariantSeeder extends Seeder
{
    public function run()
    {
        // Lấy một sản phẩm để test (ví dụ: Seagate FireCuda)
        $product = Product::where('name', 'LIKE', '%Seagate%')->first();
        
        if (!$product) {
            $product = Product::first();
        }
        
        if (!$product) {
            $this->command->info('Không tìm thấy sản phẩm nào để tạo variants');
            return;
        }
        
        $this->command->info("Tạo variants cho sản phẩm: {$product->name}");
        
        // Tạo variant màu Đen
        $blackVariant = ProductVariant::create([
            'product_id' => $product->id,
            'color_name' => 'Đen',
            'color_code' => '#000000',
            'main_image' => $product->main_image, // Sử dụng ảnh chính của sản phẩm
            'price' => $product->price,
            'sale_price' => $product->sale_price,
            'stock' => 15,
            'sku' => $product->sku . '-BLACK',
            'is_active' => true,
        ]);
        
        // Tạo variant màu Trắng
        $whiteVariant = ProductVariant::create([
            'product_id' => $product->id,
            'color_name' => 'Trắng',
            'color_code' => '#FFFFFF',
            'main_image' => $product->main_image,
            'price' => $product->price + 200000, // Giá cao hơn 200k
            'sale_price' => $product->sale_price ? $product->sale_price + 200000 : null,
            'stock' => 10,
            'sku' => $product->sku . '-WHITE',
            'is_active' => true,
        ]);
        
        // Tạo variant màu Xám
        $grayVariant = ProductVariant::create([
            'product_id' => $product->id,
            'color_name' => 'Xám',
            'color_code' => '#9CA3AF',
            'main_image' => $product->main_image,
            'price' => $product->price + 100000, // Giá cao hơn 100k
            'sale_price' => $product->sale_price ? $product->sale_price + 100000 : null,
            'stock' => 8,
            'sku' => $product->sku . '-GRAY',
            'is_active' => true,
        ]);
        
        // Tạo variant màu Xanh dương
        $blueVariant = ProductVariant::create([
            'product_id' => $product->id,
            'color_name' => 'Xanh dương',
            'color_code' => '#3B82F6',
            'main_image' => $product->main_image,
            'price' => $product->price + 150000,
            'sale_price' => $product->sale_price ? $product->sale_price + 150000 : null,
            'stock' => 5,
            'sku' => $product->sku . '-BLUE',
            'is_active' => true,
        ]);
        
        // Nếu sản phẩm có ảnh phụ, thêm vào variant images
        if ($product->images->count() > 0) {
            foreach ($product->images->take(3) as $index => $image) {
                ProductVariantImage::create([
                    'variant_id' => $blackVariant->id,
                    'image_path' => $image->image_path,
                    'sort_order' => $index,
                ]);
            }
        }
        
        $this->command->info("✅ Đã tạo 4 variants (Đen, Trắng, Xám, Xanh dương) cho sản phẩm: {$product->name}");
        $this->command->info("Bạn có thể truy cập: /products/{$product->slug} để xem kết quả");
    }
}
