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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_id')->unique()->comment('Unique identifier for the vehicle');
            $table->enum('type', ['car', 'motorbike', 'truck', 'van', 'other'])->default('other');
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->year('year')->nullable();
            $table->string('registration_number')->unique();
            $table->decimal('purchase_cost', 10, 2)->nullable();
            $table->date('purchase_date')->nullable();
            $table->foreignId('employee_id')->nullable()->constrained()->comment('Assigned driver/employee');
            $table->decimal('capacity', 10, 2)->nullable()->comment('Capacity in liters or kg');
            $table->date('insurance_expiry')->nullable();
            $table->date('inspection_expiry')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('image_path')->nullable()->comment('Path to uploaded image');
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
        Schema::dropIfExists('vehicles');
    }
};
