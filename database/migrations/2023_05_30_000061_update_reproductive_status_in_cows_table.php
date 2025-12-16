<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // MySQL specific way to modify an enum column
        DB::statement("ALTER TABLE cows MODIFY COLUMN reproductive_status ENUM('open', 'pregnant', 'lactating', 'dry', 'heifer', 'bull') DEFAULT 'open'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE cows MODIFY COLUMN reproductive_status ENUM('open', 'pregnant', 'lactating', 'dry') DEFAULT 'open'");
    }
};
