<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Xóa tất cả sản phẩm cũ
        // Product::query()->delete();

        // Lấy hoặc tạo category và brands
        $laptopCategory = Category::firstOrCreate(
            ['slug' => 'laptop'],
            ['name' => 'Laptop', 'description' => 'Laptop các loại']
        );
        
        $dell = Brand::firstOrCreate(['slug' => 'dell'], ['name' => 'Dell']);
        $asus = Brand::firstOrCreate(['slug' => 'asus'], ['name' => 'Asus']);
        $lenovo = Brand::firstOrCreate(['slug' => 'lenovo'], ['name' => 'Lenovo']);
        $hp = Brand::firstOrCreate(['slug' => 'hp'], ['name' => 'HP']);
        $acer = Brand::firstOrCreate(['slug' => 'acer'], ['name' => 'Acer']);
        $msi = Brand::firstOrCreate(['slug' => 'msi'], ['name' => 'MSI']);

        $products = [
            // Dell Laptops
            [
                'category_id' => $laptopCategory->id,
                'brand_id' => $dell->id,
                'name' => 'Dell Inspiron 15 3520',
                'slug' => Str::slug('Dell Inspiron 15 3520'),
                'sku' => 'DELL-INS15-I5-8-512',
                'description' => 'Laptop Dell Inspiron 15 3520 là lựa chọn hoàn hảo cho công việc văn phòng và học tập. Với thiết kế mỏng nhẹ, hiệu năng ổn định cùng thời lượng pin lâu dài.',
                'cpu' => 'Intel Core i5-1235U (up to 4.4GHz, 12MB Cache)',
                'ram' => '8GB DDR4 2666MHz (2x4GB)',
                'storage' => '512GB SSD M.2 PCIe NVMe',
                'screen_size' => '15.6 inch FHD (1920x1080) Anti-Glare',
                'graphics_card' => 'Intel UHD Graphics',
                'operating_system' => 'Windows 11 Home',
                'color' => 'Carbon Black',
                'price' => 15990000,
                'sale_price' => 13990000,
                'stock' => 25,
                'warranty' => '12 tháng',
                'is_active' => true,
                'is_featured' => true,
                'is_new' => true,
            ],
            [
                'category_id' => $laptopCategory->id,
                'brand_id' => $dell->id,
                'name' => 'Dell Vostro 3520',
                'slug' => Str::slug('Dell Vostro 3520'),
                'sku' => 'DELL-VOS15-I7-16-512',
                'description' => 'Dell Vostro 3520 được thiết kế dành riêng cho doanh nghiệp vừa và nhỏ. Hiệu năng mạnh mẽ, bảo mật cao và độ bền vượt trội.',
                'cpu' => 'Intel Core i7-1255U (up to 4.7GHz, 12MB Cache)',
                'ram' => '16GB DDR4 2666MHz (2x8GB)',
                'storage' => '512GB SSD M.2 PCIe NVMe',
                'screen_size' => '15.6 inch FHD (1920x1080) Anti-Glare',
                'graphics_card' => 'Intel Iris Xe Graphics',
                'operating_system' => 'Windows 11 Pro',
                'color' => 'Carbon Black',
                'price' => 21990000,
                'sale_price' => 19990000,
                'stock' => 15,
                'warranty' => '12 tháng',
                'is_active' => true,
                'is_featured' => false,
                'is_new' => true,
            ],

            // Asus Laptops
            [
                'category_id' => $laptopCategory->id,
                'brand_id' => $asus->id,
                'name' => 'Asus Vivobook 15 OLED A1505VA',
                'slug' => Str::slug('Asus Vivobook 15 OLED A1505VA'),
                'sku' => 'ASUS-VIVO15-I5-16-512',
                'description' => 'Asus Vivobook 15 OLED với màn hình OLED sống động, hiệu năng Intel thế hệ 13 mạnh mẽ. Thiết kế mỏng nhẹ, thời trang phù hợp cho mọi đối tượng.',
                'cpu' => 'Intel Core i5-13500H (up to 4.7GHz, 18MB Cache)',
                'ram' => '16GB DDR4 3200MHz',
                'storage' => '512GB SSD M.2 PCIe NVMe',
                'screen_size' => '15.6 inch 2.8K OLED (2880x1620) 120Hz',
                'graphics_card' => 'Intel Iris Xe Graphics',
                'operating_system' => 'Windows 11 Home',
                'color' => 'Indie Black',
                'price' => 18990000,
                'sale_price' => 16990000,
                'stock' => 30,
                'warranty' => '24 tháng',
                'is_active' => true,
                'is_featured' => true,
                'is_new' => true,
            ],
            [
                'category_id' => $laptopCategory->id,
                'brand_id' => $asus->id,
                'name' => 'Asus TUF Gaming A15 FA507NU',
                'slug' => Str::slug('Asus TUF Gaming A15 FA507NU'),
                'sku' => 'ASUS-TUF15-R7-16-512-4050',
                'description' => 'Laptop gaming Asus TUF A15 với AMD Ryzen 7 và RTX 4050 mang đến hiệu năng chơi game mượt mà. Thiết kế bền bỉ chuẩn quân đội MIL-STD-810H.',
                'cpu' => 'AMD Ryzen 7 7735HS (up to 4.75GHz, 16MB Cache)',
                'ram' => '16GB DDR5 4800MHz',
                'storage' => '512GB SSD M.2 PCIe NVMe',
                'screen_size' => '15.6 inch FHD (1920x1080) 144Hz IPS',
                'graphics_card' => 'NVIDIA GeForce RTX 4050 6GB GDDR6',
                'operating_system' => 'Windows 11 Home',
                'color' => 'Mecha Gray',
                'price' => 27990000,
                'sale_price' => 24990000,
                'stock' => 20,
                'warranty' => '24 tháng',
                'is_active' => true,
                'is_featured' => true,
                'is_new' => false,
            ],

            // Lenovo Laptops
            [
                'category_id' => $laptopCategory->id,
                'brand_id' => $lenovo->id,
                'name' => 'Lenovo IdeaPad Slim 3 15IAH8',
                'slug' => Str::slug('Lenovo IdeaPad Slim 3 15IAH8'),
                'sku' => 'LEN-SLIM3-I5-8-512',
                'description' => 'Lenovo IdeaPad Slim 3 mang đến sự cân bằng hoàn hảo giữa hiệu năng và giá cả. Phù hợp cho học sinh, sinh viên và nhân viên văn phòng.',
                'cpu' => 'Intel Core i5-12450H (up to 4.4GHz, 12MB Cache)',
                'ram' => '8GB DDR4 3200MHz',
                'storage' => '512GB SSD M.2 PCIe NVMe',
                'screen_size' => '15.6 inch FHD (1920x1080) IPS',
                'graphics_card' => 'Intel UHD Graphics',
                'operating_system' => 'Windows 11 Home',
                'color' => 'Arctic Grey',
                'price' => 14990000,
                'sale_price' => 12990000,
                'stock' => 35,
                'warranty' => '12 tháng',
                'is_active' => true,
                'is_featured' => false,
                'is_new' => true,
            ],
            [
                'category_id' => $laptopCategory->id,
                'brand_id' => $lenovo->id,
                'name' => 'Lenovo ThinkPad E14 Gen 5',
                'slug' => Str::slug('Lenovo ThinkPad E14 Gen 5'),
                'sku' => 'LEN-E14-I7-16-512',
                'description' => 'ThinkPad E14 Gen 5 là laptop doanh nghiệp với độ bền cao, bảo mật tốt và hiệu năng ổn định. Bàn phím TrackPoint huyền thoại.',
                'cpu' => 'Intel Core i7-1355U (up to 5.0GHz, 12MB Cache)',
                'ram' => '16GB DDR4 3200MHz',
                'storage' => '512GB SSD M.2 PCIe NVMe',
                'screen_size' => '14 inch FHD (1920x1080) IPS Anti-Glare',
                'graphics_card' => 'Intel Iris Xe Graphics',
                'operating_system' => 'Windows 11 Pro',
                'color' => 'Black',
                'price' => 23990000,
                'sale_price' => 21990000,
                'stock' => 18,
                'warranty' => '24 tháng',
                'is_active' => true,
                'is_featured' => true,
                'is_new' => false,
            ],

            // HP Laptops
            [
                'category_id' => $laptopCategory->id,
                'brand_id' => $hp->id,
                'name' => 'HP Pavilion 15-eg2081TU',
                'slug' => Str::slug('HP Pavilion 15-eg2081TU'),
                'sku' => 'HP-PAV15-I5-8-512',
                'description' => 'HP Pavilion 15 với thiết kế sang trọng, màn hình sắc nét và hiệu năng tốt. Lựa chọn lý tưởng cho công việc và giải trí.',
                'cpu' => 'Intel Core i5-1235U (up to 4.4GHz, 12MB Cache)',
                'ram' => '8GB DDR4 3200MHz',
                'storage' => '512GB SSD M.2 PCIe NVMe',
                'screen_size' => '15.6 inch FHD (1920x1080) IPS',
                'graphics_card' => 'Intel Iris Xe Graphics',
                'operating_system' => 'Windows 11 Home',
                'color' => 'Natural Silver',
                'price' => 16990000,
                'sale_price' => 14990000,
                'stock' => 28,
                'warranty' => '12 tháng',
                'is_active' => true,
                'is_featured' => false,
                'is_new' => true,
            ],

            // Acer Laptops
            [
                'category_id' => $laptopCategory->id,
                'brand_id' => $acer->id,
                'name' => 'Acer Aspire 5 A515-58GM',
                'slug' => Str::slug('Acer Aspire 5 A515-58GM'),
                'sku' => 'ACER-ASP5-I5-16-512-2050',
                'description' => 'Acer Aspire 5 với card đồ họa rời RTX 2050 mang đến khả năng xử lý đồ họa tốt. Phù hợp cho thiết kế và gaming nhẹ.',
                'cpu' => 'Intel Core i5-13420H (up to 4.6GHz, 12MB Cache)',
                'ram' => '16GB DDR4 3200MHz',
                'storage' => '512GB SSD M.2 PCIe NVMe',
                'screen_size' => '15.6 inch FHD (1920x1080) IPS',
                'graphics_card' => 'NVIDIA GeForce RTX 2050 4GB GDDR6',
                'operating_system' => 'Windows 11 Home',
                'color' => 'Steel Gray',
                'price' => 19990000,
                'sale_price' => 17990000,
                'stock' => 22,
                'warranty' => '12 tháng',
                'is_active' => true,
                'is_featured' => false,
                'is_new' => true,
            ],

            // MSI Gaming Laptops
            [
                'category_id' => $laptopCategory->id,
                'brand_id' => $msi->id,
                'name' => 'MSI GF63 Thin 11UC',
                'slug' => Str::slug('MSI GF63 Thin 11UC'),
                'sku' => 'MSI-GF63-I5-8-512-3050',
                'description' => 'MSI GF63 Thin là laptop gaming mỏng nhẹ với hiệu năng tốt. Card đồ họa RTX 3050 cho trải nghiệm gaming mượt mà.',
                'cpu' => 'Intel Core i5-11400H (up to 4.5GHz, 12MB Cache)',
                'ram' => '8GB DDR4 3200MHz',
                'storage' => '512GB SSD M.2 PCIe NVMe',
                'screen_size' => '15.6 inch FHD (1920x1080) 144Hz IPS',
                'graphics_card' => 'NVIDIA GeForce RTX 3050 4GB GDDR6',
                'operating_system' => 'Windows 11 Home',
                'color' => 'Black',
                'price' => 22990000,
                'sale_price' => 19990000,
                'stock' => 15,
                'warranty' => '24 tháng',
                'is_active' => true,
                'is_featured' => true,
                'is_new' => false,
            ],
            [
                'category_id' => $laptopCategory->id,
                'brand_id' => $msi->id,
                'name' => 'MSI Katana 15 B13VGK',
                'slug' => Str::slug('MSI Katana 15 B13VGK'),
                'sku' => 'MSI-KAT15-I7-16-1TB-4070',
                'description' => 'MSI Katana 15 với RTX 4070 mang đến hiệu năng gaming đỉnh cao. Thiết kế lấy cảm hứng từ thanh kiếm Samurai.',
                'cpu' => 'Intel Core i7-13620H (up to 4.9GHz, 24MB Cache)',
                'ram' => '16GB DDR5 4800MHz',
                'storage' => '1TB SSD M.2 PCIe NVMe Gen4',
                'screen_size' => '15.6 inch FHD (1920x1080) 144Hz IPS',
                'graphics_card' => 'NVIDIA GeForce RTX 4070 8GB GDDR6',
                'operating_system' => 'Windows 11 Home',
                'color' => 'Black',
                'price' => 39990000,
                'sale_price' => 36990000,
                'stock' => 10,
                'warranty' => '24 tháng',
                'is_active' => true,
                'is_featured' => true,
                'is_new' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Đã tạo ' . count($products) . ' sản phẩm mới!');
    }
}
