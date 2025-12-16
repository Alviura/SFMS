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
        Schema::create('field_equipment_fuels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('field_equipment')->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained()->onDelete('set null')->comment('Employee who refueled the equipment');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the fuel entry');
            $table->date('fuel_date');
            $table->time('fuel_time')->nullable();
            $table->decimal('quantity', 10, 2)->comment('Quantity of fuel added');
            $table->string('fuel_type')->comment('Type of fuel (diesel, petrol, etc.)');
            $table->enum('unit', ['liter', 'gallon'])->default('liter');
            $table->decimal('price_per_unit', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->decimal('meter_reading', 10, 2)->nullable()->comment('Meter/odometer reading at refueling');
            $table->decimal('distance_since_last_refuel', 10, 2)->nullable()->comment('Distance traveled since last refueling');
            $table->decimal('hours_since_last_refuel', 10, 2)->nullable()->comment('Hours operated since last refueling');
            $table->decimal('fuel_efficiency', 10, 2)->nullable()->comment('Calculated fuel efficiency (distance/quantity)');
            $table->decimal('fuel_consumption_rate', 10, 2)->nullable()->comment('Calculated fuel consumption rate (quantity/hours)');
            $table->string('fuel_station')->nullable();
            $table->string('invoice_number')->nullable();
            $table->string('receipt_file_path')->nullable()->comment('Path to uploaded receipt file');
            $table->boolean('is_full_tank')->default(true);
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
        Schema::dropIfExists('field_equipment_fuels');
    }
};
