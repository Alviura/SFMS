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
        Schema::create('vehicle_maintenance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained()->comment('Employee who performed or supervised the maintenance');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the maintenance log');
            $table->enum('maintenance_type', ['routine', 'repair', 'inspection', 'emergency', 'other'])->default('routine');
            $table->string('service_provider')->nullable()->comment('Garage or mechanic name');
            $table->string('service_provider_contact')->nullable();
            $table->text('description');
            $table->text('parts_replaced')->nullable();
            $table->decimal('parts_cost', 10, 2)->nullable();
            $table->decimal('labor_cost', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2);
            $table->decimal('odometer_reading', 10, 2)->nullable()->comment('Odometer reading in kilometers');
            $table->date('maintenance_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled');
            $table->date('next_maintenance_date')->nullable();
            $table->string('invoice_number')->nullable();
            $table->string('invoice_path')->nullable()->comment('Path to uploaded invoice');
            $table->string('images_path')->nullable()->comment('Path to uploaded images');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_maintenance_logs');
    }
};
