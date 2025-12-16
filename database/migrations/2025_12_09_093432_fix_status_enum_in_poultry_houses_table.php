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
        // Change enum values from ['available', 'occupied', 'maintenance', 'cleaning']
        // to match form values: ['active', 'inactive', 'maintenance', 'under_construction']
        DB::statement("ALTER TABLE poultry_houses MODIFY COLUMN status ENUM('active', 'inactive', 'maintenance', 'under_construction') DEFAULT 'active'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE poultry_houses MODIFY COLUMN status ENUM('available', 'occupied', 'maintenance', 'cleaning') DEFAULT 'available'");
    }
};
