<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class FlashSaleSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get some existing products and add flash sale prices
        $products = Product::inRandomOrder()->take(6)->get();

        foreach ($products as $product) {
            // Calculate discount (20% - 50%)
            $discountPercent = rand(20, 50);
            $salePrice = $product->price * (1 - $discountPercent / 100);

            $product->update([
                'sale_price' => round($salePrice, 2),
                'discount_percent' => $discountPercent,
            ]);
        }

        $this->command->info('Flash sale products created successfully!');
    }
}
