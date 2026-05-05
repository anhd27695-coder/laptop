<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cart_item_id')->nullable()->constrained('cart_items')->nullOnDelete();

            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('flash_sale_id')->nullable()->constrained('flash_sales')->nullOnDelete();

            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();

            $table->unsignedInteger('quantity');
            $table->string('status', 20)->default('active'); // active|attached|confirmed|released|expired
            $table->dateTime('expires_at')->index();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};

