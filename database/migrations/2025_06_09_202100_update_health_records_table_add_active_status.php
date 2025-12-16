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
        // Modify the enum to include 'active' as a possible value
        DB::statement("ALTER TABLE health_records MODIFY COLUMN status ENUM('pending', 'in_progress', 'completed', 'resolved', 'active') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to the previous enum values
        DB::statement("ALTER TABLE health_records MODIFY COLUMN status ENUM('pending', 'in_progress', 'completed', 'resolved') DEFAULT 'pending'");
    }
};
