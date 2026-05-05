<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Voucher;
use Carbon\Carbon;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $vouchers = [
            [
                'code' => 'WELCOME10',
                'name' => 'Giảm 10% cho đơn hàng đầu tiên',
                'description' => 'Giảm 10% cho đơn hàng đầu tiên, tối đa 100.000đ',
                'type' => 'percentage',
                'value' => 10,
                'min_order_value' => 500000,
                'max_discount' => 100000,
                'usage_limit' => 100,
                'used_count' => 0,
                'start_date' => Carbon::now()->subDays(7),
                'end_date' => Carbon::now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'SALE50K',
                'name' => 'Giảm 50.000đ',
                'description' => 'Giảm 50.000đ cho đơn hàng từ 1.000.000đ',
                'type' => 'fixed',
                'value' => 50000,
                'min_order_value' => 1000000,
                'max_discount' => null,
                'usage_limit' => 50,
                'used_count' => 0,
                'start_date' => Carbon::now()->subDays(7),
                'end_date' => Carbon::now()->addMonths(2),
                'is_active' => true,
            ],
            [
                'code' => 'FREESHIP',
                'name' => 'Miễn phí vận chuyển',
                'description' => 'Miễn phí vận chuyển cho đơn hàng từ 500.000đ',
                'type' => 'fixed',
                'value' => 50000,
                'min_order_value' => 500000,
                'max_discount' => null,
                'usage_limit' => 200,
                'used_count' => 0,
                'start_date' => Carbon::now()->subDays(7),
                'end_date' => Carbon::now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'MEGA20',
                'name' => 'Giảm 20% - Mega Sale',
                'description' => 'Giảm 20% cho đơn hàng từ 2.000.000đ, tối đa 500.000đ',
                'type' => 'percentage',
                'value' => 20,
                'min_order_value' => 2000000,
                'max_discount' => 500000,
                'usage_limit' => 30,
                'used_count' => 0,
                'start_date' => Carbon::now()->subDays(7),
                'end_date' => Carbon::now()->addMonths(1),
                'is_active' => true,
            ],
            [
                'code' => 'VIP100K',
                'name' => 'Giảm 100.000đ - VIP',
                'description' => 'Giảm 100.000đ cho đơn hàng từ 3.000.000đ',
                'type' => 'fixed',
                'value' => 100000,
                'min_order_value' => 3000000,
                'max_discount' => null,
                'usage_limit' => 20,
                'used_count' => 0,
                'start_date' => Carbon::now()->subDays(7),
                'end_date' => Carbon::now()->addMonths(1),
                'is_active' => true,
            ],
        ];

        foreach ($vouchers as $voucher) {
            Voucher::updateOrCreate(
                ['code' => $voucher['code']],
                $voucher
            );
        }
    }
}
