<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Voucher;
use Carbon\Carbon;

class WelcomeVoucherSeeder extends Seeder
{
    public function run()
    {
        Voucher::updateOrCreate(
            ['code' => 'WELCOMETVM'],
            [
                'name' => 'Voucher Chào Mừng',
                'type' => 'percentage',
                'value' => 10,
                'max_discount' => 100000,
                'min_order_value' => 0,
                'usage_limit' => null,
                'used_count' => 0,
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()->addYear(),
                'is_active' => true,
                'description' => 'Mã giảm giá 10% tối đa 100k cho khách hàng mới đăng ký newsletter'
            ]
        );

        $this->command->info('✅ Voucher WELCOMETVM created successfully!');
        $this->command->info('   - Code: WELCOMETVM');
        $this->command->info('   - Discount: 10% (max 100,000₫)');
        $this->command->info('   - Valid until: ' . Carbon::now()->addYear()->format('Y-m-d'));
    }
}
