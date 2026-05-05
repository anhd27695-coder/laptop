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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('color_name'); // Tên màu (VD: "Đen", "Trắng", "Xám")
            $table->string('color_code')->nullable(); // Mã màu hex (VD: "#000000")
            $table->string('main_image')->nullable(); // Ảnh chính của variant này
            $table->decimal('price', 15, 2)->nullable(); // Giá riêng cho variant (nếu khác với sản phẩm chính)
            $table->decimal('sale_price', 15, 2)->nullable(); // Giá sale riêng
            $table->integer('stock')->default(0); // Số lượng tồn kho riêng
            $table->string('sku')->nullable(); // SKU riêng cho variant
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Index để tìm kiếm nhanh
            $table->index(['product_id', 'color_name']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_variants');
    }
};
