<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // We use raw SQL because modifying enum columns in Laravel/Doctrine DBAL can be tricky
        // This command redefines the ENUM column to include 'vnpay'
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('cod', 'bank_transfer', 'credit_card', 'momo', 'zalopay', 'vnpay') NOT NULL DEFAULT 'cod'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert back to original ENUM list
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('cod', 'bank_transfer', 'credit_card', 'momo', 'zalopay') NOT NULL DEFAULT 'cod'");
    }
};
