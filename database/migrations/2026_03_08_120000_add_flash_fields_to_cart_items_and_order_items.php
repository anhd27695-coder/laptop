<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            // flash_sale_id references flash_sales table
            if (!Schema::hasColumn('cart_items', 'flash_sale_id')) {
                $table->foreignId('flash_sale_id')->nullable()->after('product_id')
                      ->constrained('flash_sales')->nullOnDelete();
            }
            if (!Schema::hasColumn('cart_items', 'flash_price')) {
                $table->decimal('flash_price', 12, 2)->nullable()->after('flash_sale_id');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'flash_sale_id')) {
                $table->foreignId('flash_sale_id')->nullable()->after('product_id')
                      ->constrained('flash_sales')->nullOnDelete();
            }
            if (!Schema::hasColumn('order_items', 'flash_price')) {
                $table->decimal('flash_price', 12, 2)->nullable()->after('price');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            if (Schema::hasColumn('cart_items', 'flash_price')) {
                $table->dropColumn('flash_price');
            }
            if (Schema::hasColumn('cart_items', 'flash_sale_id')) {
                $table->dropForeign(['flash_sale_id']);
                $table->dropColumn('flash_sale_id');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'flash_price')) {
                $table->dropColumn('flash_price');
            }
            if (Schema::hasColumn('order_items', 'flash_sale_id')) {
                $table->dropForeign(['flash_sale_id']);
                $table->dropColumn('flash_sale_id');
            }
        });
    }
};