<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change enum values from 'semi-automatic' to 'semi_automatic'
        DB::statement("ALTER TABLE poultry_houses MODIFY COLUMN feeding_system ENUM('manual', 'automatic', 'semi_automatic') NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values with hyphen
        DB::statement("ALTER TABLE poultry_houses MODIFY COLUMN feeding_system ENUM('manual', 'automatic', 'semi-automatic') NULL");
    }
};
