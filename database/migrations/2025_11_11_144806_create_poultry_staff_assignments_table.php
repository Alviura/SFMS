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
        Schema::create('poultry_staff_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('farm_id')->nullable()->constrained('poultry_farms')->onDelete('cascade');
            $table->foreignId('house_id')->nullable()->constrained('poultry_houses')->onDelete('set null');
            $table->foreignId('batch_id')->nullable()->constrained('poultry_batches')->onDelete('set null');
            $table->string('role'); // supervisor, feeder, collector, health_officer, etc.
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'completed'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['employee_id', 'status']);
            $table->index(['farm_id', 'status']);
            $table->index('start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poultry_staff_assignments');
    }
};
