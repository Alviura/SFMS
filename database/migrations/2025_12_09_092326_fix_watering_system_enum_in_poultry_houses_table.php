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
        // Change enum values from ['manual', 'nipple', 'bell_drinker'] to match form values
        DB::statement("ALTER TABLE poultry_houses MODIFY COLUMN watering_system ENUM('nipple', 'bell', 'trough') NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE poultry_houses MODIFY COLUMN watering_system ENUM('manual', 'nipple', 'bell_drinker') NULL");
    }
};
