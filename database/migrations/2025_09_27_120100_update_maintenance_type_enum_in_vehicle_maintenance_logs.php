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
        // Update the enum to include preventive and corrective
        DB::statement("ALTER TABLE vehicle_maintenance_logs MODIFY COLUMN maintenance_type ENUM('routine', 'preventive', 'corrective', 'repair', 'inspection', 'emergency', 'other') DEFAULT 'routine'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum
        DB::statement("ALTER TABLE vehicle_maintenance_logs MODIFY COLUMN maintenance_type ENUM('routine', 'repair', 'inspection', 'emergency', 'other') DEFAULT 'routine'");
    }
};
