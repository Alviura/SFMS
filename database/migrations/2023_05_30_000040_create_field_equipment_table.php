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
        Schema::create('field_equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('model')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('serial_number')->nullable();
            $table->enum('type', [
                'tractor', 
                'harvester', 
                'planter', 
                'sprayer', 
                'irrigation', 
                'tillage', 
                'transport', 
                'other'
            ])->default('other');
            $table->enum('status', [
                'operational', 
                'maintenance', 
                'repair', 
                'retired'
            ])->default('operational');
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 12, 2)->nullable();
            $table->date('warranty_expiry')->nullable();
            $table->decimal('current_value', 12, 2)->nullable();
            $table->integer('expected_lifetime_years')->nullable();
            $table->decimal('annual_depreciation_rate', 5, 2)->nullable()->comment('Annual depreciation rate in percentage');
            $table->decimal('fuel_consumption_rate', 8, 2)->nullable()->comment('Fuel consumption rate (e.g., liters per hour)');
            $table->string('fuel_type')->nullable();
            $table->decimal('horsepower', 8, 2)->nullable();
            $table->decimal('capacity', 8, 2)->nullable()->comment('Capacity in appropriate units');
            $table->string('capacity_unit')->nullable()->comment('Unit for capacity (e.g., liters, kg, acres/hour)');
            $table->decimal('width', 8, 2)->nullable()->comment('Working width in meters');
            $table->decimal('maintenance_cost_ytd', 12, 2)->nullable()->comment('Year-to-date maintenance cost');
            $table->decimal('operating_cost_per_hour', 8, 2)->nullable();
            $table->decimal('operating_cost_per_acre', 8, 2)->nullable();
            $table->decimal('total_hours', 10, 2)->nullable()->comment('Total operating hours');
            $table->decimal('hours_ytd', 10, 2)->nullable()->comment('Year-to-date operating hours');
            $table->date('last_maintenance_date')->nullable();
            $table->date('next_maintenance_date')->nullable();
            $table->text('maintenance_notes')->nullable();
            $table->string('storage_location')->nullable();
            $table->string('operator')->nullable()->comment('Primary operator name or ID');
            $table->text('notes')->nullable();
            $table->string('image_path')->nullable()->comment('Path to equipment image');
            $table->string('documents_path')->nullable()->comment('Path to equipment documents');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_equipment');
    }
};
