<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vehicle_maintenance_logs', function (Blueprint $table) {
            // Add the missing next_service_date column
            $table->date('next_service_date')->nullable()->after('next_maintenance_date')->comment('Next service date (duplicate of next_maintenance_date for form compatibility)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_maintenance_logs', function (Blueprint $table) {
            $table->dropColumn('next_service_date');
        });
    }
};
