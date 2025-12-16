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
        Schema::create('field_equipment_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('field_equipment')->onDelete('cascade');
            $table->foreignId('field_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('crop_planting_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('employee_id')->nullable()->constrained()->comment('Employee who operated the equipment');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the usage');
            $table->date('usage_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->decimal('hours_used', 8, 2);
            $table->decimal('area_covered', 10, 2)->nullable()->comment('Area covered in acres/hectares');
            $table->enum('area_unit', ['acre', 'hectare'])->default('acre');
            $table->string('activity_type')->nullable()->comment('Type of activity performed');
            $table->text('description')->nullable();
            $table->decimal('fuel_used', 8, 2)->nullable()->comment('Fuel used in liters/gallons');
            $table->string('fuel_unit')->default('liter')->comment('Unit of fuel (liter, gallon)');
            $table->decimal('fuel_cost', 10, 2)->nullable();
            $table->decimal('operator_cost', 10, 2)->nullable();
            $table->decimal('other_costs', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->decimal('start_meter', 10, 2)->nullable()->comment('Starting meter/odometer reading');
            $table->decimal('end_meter', 10, 2)->nullable()->comment('Ending meter/odometer reading');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_equipment_usages');
    }
};
