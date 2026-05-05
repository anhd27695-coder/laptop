<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // For MySQL, we need to modify the enum with backticks to avoid issues
        DB::statement(
            "ALTER TABLE orders 
             CHANGE COLUMN status status 
             ENUM('pending', 'processing', 'shipped', 'delivered', 'completed', 'cancelled') 
             DEFAULT 'pending' NOT NULL"
        );
    }

    public function down()
    {
        // Revert to original enum
        DB::statement(
            "ALTER TABLE orders 
             CHANGE COLUMN status status 
             ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') 
             DEFAULT 'pending' NOT NULL"
        );
    }
};
