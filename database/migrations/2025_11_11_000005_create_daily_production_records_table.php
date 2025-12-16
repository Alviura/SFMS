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
        Schema::create('daily_production_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->date('record_date');
            
            // Daily Status
            $table->integer('bird_count');
            $table->integer('mortality_count')->default(0);
            $table->integer('culled_count')->default(0);
            $table->text('mortality_reason')->nullable();
            
            // Feed Consumption
            $table->decimal('feed_consumed_kg', 10, 2)->default(0);
            $table->decimal('feed_cost', 10, 2)->default(0);
            
            // Water Consumption
            $table->decimal('water_consumed_liters', 10, 2)->default(0);
            
            // Weight Tracking (for broilers)
            $table->decimal('average_weight_grams', 8, 2)->nullable();
            $table->integer('sample_size')->nullable();
            
            // FCR Calculation
            $table->decimal('fcr', 5, 3)->nullable()->comment('Feed Conversion Ratio');
            
            // Environmental Data
            $table->decimal('temperature_celsius', 4, 1)->nullable();
            $table->decimal('humidity_percent', 4, 1)->nullable();
            
            // Health Status
            $table->enum('health_status', ['good', 'fair', 'poor', 'disease_outbreak'])->default('good');
            $table->text('health_notes')->nullable();
            
            // Recording Info
            $table->unsignedBigInteger('recorded_by');
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();

            // Foreign keys
            $table->foreign('batch_id')->references('id')->on('poultry_batches')->onDelete('cascade');
            $table->foreign('recorded_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->unique(['batch_id', 'record_date']);
            $table->index('record_date');
            $table->index('health_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_production_records');
    }
};
