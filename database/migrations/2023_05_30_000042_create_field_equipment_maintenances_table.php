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
        Schema::create('field_equipment_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('field_equipment')->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained()->onDelete('set null')->comment('Employee who performed the maintenance');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the maintenance');
            $table->date('maintenance_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->decimal('hours_spent', 8, 2)->nullable();
            $table->enum('maintenance_type', [
                'scheduled', 
                'preventive', 
                'corrective', 
                'emergency', 
                'inspection', 
                'other'
            ])->default('scheduled');
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('meter_reading', 10, 2)->nullable()->comment('Meter/odometer reading at maintenance');
            $table->decimal('parts_cost', 10, 2)->nullable();
            $table->decimal('labor_cost', 10, 2)->nullable();
            $table->decimal('service_cost', 10, 2)->nullable();
            $table->decimal('other_costs', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->boolean('is_warranty_claim')->default(false);
            $table->string('warranty_claim_number')->nullable();
            $table->boolean('is_completed')->default(true);
            $table->date('next_maintenance_date')->nullable();
            $table->decimal('next_maintenance_meter', 10, 2)->nullable()->comment('Meter reading for next maintenance');
            $table->text('parts_replaced')->nullable()->comment('List of parts replaced');
            $table->text('parts_repaired')->nullable()->comment('List of parts repaired');
            $table->text('issues_found')->nullable();
            $table->text('recommendations')->nullable();
            $table->string('service_provider')->nullable()->comment('External service provider if applicable');
            $table->string('invoice_number')->nullable();
            $table->string('receipt_file_path')->nullable()->comment('Path to uploaded receipt/invoice file');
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
        Schema::dropIfExists('field_equipment_maintenances');
    }
};
