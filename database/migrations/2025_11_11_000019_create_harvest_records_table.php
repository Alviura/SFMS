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
        Schema::create('harvest_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->date('harvest_date');
            
            // Quantity
            $table->integer('birds_harvested');
            $table->decimal('total_live_weight_kg', 10, 2)->nullable();
            $table->decimal('average_weight_kg', 6, 3)->nullable();
            
            // Processing
            $table->decimal('processed_weight_kg', 10, 2)->nullable();
            $table->decimal('dressing_percentage', 5, 2)->nullable();
            
            // Grading
            $table->integer('grade_a_count')->default(0);
            $table->decimal('grade_a_weight_kg', 10, 2)->default(0);
            $table->integer('grade_b_count')->default(0);
            $table->decimal('grade_b_weight_kg', 10, 2)->default(0);
            $table->integer('grade_c_count')->default(0);
            $table->decimal('grade_c_weight_kg', 10, 2)->default(0);
            $table->integer('rejected_count')->default(0);
            
            // Cost
            $table->decimal('harvest_cost', 10, 2)->nullable();
            $table->decimal('processing_cost', 10, 2)->nullable();
            
            // Personnel
            $table->unsignedBigInteger('supervisor_id')->nullable();
            $table->unsignedBigInteger('recorded_by');
            
            // Quality
            $table->enum('quality_rating', ['excellent', 'good', 'fair', 'poor'])->nullable();
            $table->text('quality_notes')->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('batch_id')->references('id')->on('poultry_batches')->onDelete('restrict');
            $table->foreign('supervisor_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('recorded_by')->references('id')->on('users')->onDelete('restrict');

            // Indexes
            $table->index('harvest_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvest_records');
    }
};
