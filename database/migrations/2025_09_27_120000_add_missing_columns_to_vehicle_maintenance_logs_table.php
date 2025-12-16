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
            // Add missing columns for enhanced maintenance tracking
            $table->string('service_type')->nullable()->after('maintenance_type')->comment('Specific type of service performed');
            $table->decimal('labor_hours', 8, 2)->nullable()->after('labor_cost')->comment('Hours of labor');
            $table->decimal('labor_rate', 8, 2)->nullable()->after('labor_hours')->comment('Labor rate per hour');
            $table->decimal('other_costs', 10, 2)->nullable()->after('labor_rate')->comment('Other miscellaneous costs');
            $table->decimal('next_service_odometer', 10, 2)->nullable()->after('next_maintenance_date')->comment('Odometer reading for next service');
            $table->date('warranty_expiry')->nullable()->after('next_service_odometer')->comment('Warranty expiry date');
            $table->string('technician')->nullable()->after('warranty_expiry')->comment('Technician who performed the work');
            $table->unsignedBigInteger('created_by')->nullable()->after('notes');
            $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            
            // Add foreign key constraints for audit trail
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_maintenance_logs', function (Blueprint $table) {
            // Drop foreign keys first
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
            
            // Drop columns
            $table->dropColumn([
                'service_type',
                'labor_hours',
                'labor_rate',
                'other_costs',
                'next_service_odometer',
                'warranty_expiry',
                'technician',
                'created_by',
                'updated_by'
            ]);
        });
    }
};
