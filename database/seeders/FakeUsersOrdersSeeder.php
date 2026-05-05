<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class FakeUsersOrdersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('vi_VN');
        
        // Lấy danh sách sản phẩm có sẵn
        $products = Product::where('is_active', true)->where('stock', '>', 0)->get();
        
        if ($products->isEmpty()) {
            $this->command->error('Không có sản phẩm nào trong database. Vui lòng chạy ProductSeeder trước!');
            return;
        }

        $this->command->info('Bắt đầu tạo 100 user và đơn hàng...');

        // Xóa các user fake cũ nếu có
        $this->command->info('Xóa các user fake cũ (nếu có)...');
        User::where('email', 'like', 'user%@nexttech.vn')->delete();


        // Danh sách tên Việt Nam phổ biến
        $firstNames = [
            'Nguyễn', 'Trần', 'Lê', 'Phạm', 'Hoàng', 'Huỳnh', 'Phan', 'Vũ', 'Võ', 'Đặng',
            'Bùi', 'Đỗ', 'Hồ', 'Ngô', 'Dương', 'Lý', 'Đinh', 'Mai', 'Tô', 'Trịnh'
        ];
        
        $middleNames = ['Văn', 'Thị', 'Hữu', 'Đức', 'Minh', 'Hoàng', 'Quốc', 'Thanh', 'Tuấn', 'Anh'];
        
        $lastNames = [
            'An', 'Bình', 'Cường', 'Dũng', 'Hùng', 'Khoa', 'Long', 'Nam', 'Phong', 'Quân',
            'Tài', 'Tuấn', 'Vinh', 'Hà', 'Lan', 'Linh', 'Mai', 'Nga', 'Phương', 'Thảo',
            'Trang', 'Vy', 'Yến', 'Hương', 'Chi', 'Nhung', 'Hằng', 'Hạnh', 'Huyền', 'Thư'
        ];

        $cities = [
            'Hà Nội', 'Hồ Chí Minh', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ', 
            'Biên Hòa', 'Nha Trang', 'Huế', 'Vũng Tàu', 'Buôn Ma Thuột',
            'Quy Nhơn', 'Thái Nguyên', 'Nam Định', 'Vinh', 'Hạ Long'
        ];

        $paymentMethods = ['cod', 'vnpay', 'momo'];
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        
        // Tạo 100 users
        for ($i = 1; $i <= 100; $i++) {
            // Tạo tên người dùng
            $fullName = $firstNames[array_rand($firstNames)] . ' ' . 
                       $middleNames[array_rand($middleNames)] . ' ' . 
                       $lastNames[array_rand($lastNames)];
            
            // Tạo email duy nhất
            $email = 'user' . $i . '@nexttech.vn';
            
            // Tạo user
            $user = User::create([
                'name' => $fullName,
                'email' => $email,
                'password' => Hash::make('password123'),
                'phone' => '0' . $faker->numberBetween(300000000, 999999999),
                'address' => $faker->streetAddress,
                'city' => $cities[array_rand($cities)],
                'postal_code' => $faker->numberBetween(10000, 99999),
                'role' => 'user',
                'email_verified_at' => now(),
                'points' => $faker->numberBetween(0, 5000),
            ]);


            // Mỗi user sẽ có từ 1-5 đơn hàng
            $numberOfOrders = $faker->numberBetween(1, 5);
            
            for ($j = 0; $j < $numberOfOrders; $j++) {
                // Chọn ngẫu nhiên 1-4 sản phẩm cho đơn hàng
                $numberOfProducts = $faker->numberBetween(1, 4);
                $selectedProducts = $products->random(min($numberOfProducts, $products->count()));
                
                $subtotal = 0;
                $orderItems = [];
                
                foreach ($selectedProducts as $product) {
                    $quantity = $faker->numberBetween(1, 3);
                    $price = $product->sale_price ?? $product->price;
                    $itemSubtotal = $price * $quantity;
                    $subtotal += $itemSubtotal;
                    
                    $orderItems[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'quantity' => $quantity,
                        'price' => $price,
                        'subtotal' => $itemSubtotal,
                    ];
                }
                
                // Tính phí vận chuyển và tổng tiền
                $shippingCost = $faker->randomElement([0, 30000, 50000, 75000]);
                $discount = $faker->randomElement([0, 50000, 100000, 200000]);
                $tax = 0; // Không tính thuế
                $total = $subtotal + $shippingCost - $discount;
                
                // Chọn payment method và status
                $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
                $status = $statuses[array_rand($statuses)];
                
                // Xác định payment status
                $paymentStatus = 'pending';
                if ($paymentMethod === 'vnpay' || $paymentMethod === 'momo') {
                    $paymentStatus = $faker->randomElement(['paid', 'pending']);
                } elseif ($status === 'delivered') {
                    $paymentStatus = 'paid';
                }

                
                // Tạo timestamps cho order
                $createdAt = $faker->dateTimeBetween('-6 months', 'now');
                $paidAt = null;
                $shippedAt = null;
                $deliveredAt = null;
                
                if ($paymentStatus === 'paid') {
                    $paidAt = (clone $createdAt)->modify('+' . $faker->numberBetween(1, 60) . ' minutes');
                }
                
                if (in_array($status, ['shipped', 'delivered'])) {
                    $shippedAt = (clone $createdAt)->modify('+' . $faker->numberBetween(1, 3) . ' days');
                }
                
                if ($status === 'delivered') {
                    $deliveredAt = (clone $shippedAt)->modify('+' . $faker->numberBetween(1, 5) . ' days');
                }
                
                // Tạo order
                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => Order::generateOrderNumber(),
                    'customer_name' => $user->name,
                    'customer_email' => $user->email,
                    'customer_phone' => $user->phone,
                    'shipping_address' => $user->address,
                    'shipping_city' => $user->city,
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'tax' => $tax,
                    'discount' => $discount,
                    'voucher_code' => $discount > 0 ? 'FAKE' . $faker->numberBetween(100, 999) : null,
                    'total' => $total,
                    'payment_method' => $paymentMethod,
                    'payment_status' => $paymentStatus,
                    'status' => $status,
                    'notes' => $faker->optional(0.3)->sentence(),
                    'paid_at' => $paidAt,
                    'shipped_at' => $shippedAt,
                    'delivered_at' => $deliveredAt,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                
                // Tạo order items
                foreach ($orderItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'product_name' => $item['product_name'],
                        'product_sku' => $item['product_sku'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['subtotal'],
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                }
            }
            
            // Hiển thị tiến trình
            if ($i % 10 == 0) {
                $this->command->info("Đã tạo {$i}/100 users...");
            }
        }
        
        $this->command->info('✅ Hoàn thành! Đã tạo 100 users và ' . Order::count() . ' đơn hàng.');
    }
}
