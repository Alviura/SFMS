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
        Schema::create('vehicle_fuel_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained()->comment('Driver/employee who filled the fuel');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the fuel log');
            $table->foreignId('milk_transportation_id')->nullable()->constrained('milk_transportations')->onDelete('set null')->comment('Related transportation trip');
            $table->enum('fuel_type', ['petrol', 'diesel', 'other'])->default('diesel');
            $table->decimal('quantity', 10, 2)->comment('Quantity in liters');
            $table->decimal('cost_per_liter', 10, 2);
            $table->decimal('total_cost', 10, 2);
            $table->string('fuel_station')->nullable();
            $table->decimal('odometer_reading', 10, 2)->nullable()->comment('Odometer reading in kilometers');
            $table->date('fill_date');
            $table->time('fill_time');
            $table->string('receipt_number')->nullable();
            $table->string('receipt_path')->nullable()->comment('Path to uploaded receipt');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_fuel_logs');
    }
};
