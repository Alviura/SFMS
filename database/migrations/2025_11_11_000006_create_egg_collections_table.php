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
        Schema::create('egg_collections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->date('collection_date');
            $table->time('collection_time')->nullable();
            
            // Egg Counts by Grade
            $table->integer('grade_a_count')->default(0);
            $table->integer('grade_b_count')->default(0);
            $table->integer('grade_c_count')->default(0);
            $table->integer('cracked_count')->default(0);
            $table->integer('double_yolk_count')->default(0);
            $table->integer('dirty_count')->default(0);
            
            // Total
            $table->integer('total_eggs_collected');
            
            // Weight
            $table->decimal('total_weight_kg', 10, 2)->nullable();
            $table->decimal('average_weight_grams', 6, 2)->nullable();
            
            // Production Rate
            $table->decimal('production_rate_percent', 5, 2)->nullable();
            
            // Storage
            $table->unsignedBigInteger('stored_in_warehouse_id')->nullable();
            $table->integer('tray_count')->default(0)->comment('1 tray = 30 eggs');
            
            // Quality
            $table->enum('quality_rating', ['excellent', 'good', 'fair', 'poor'])->default('good');
            $table->text('quality_notes')->nullable();
            
            // Recording
            $table->unsignedBigInteger('collected_by');
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();

            // Foreign keys
            $table->foreign('batch_id')->references('id')->on('poultry_batches')->onDelete('cascade');
            $table->foreign('collected_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('collection_date');
            $table->index(['batch_id', 'collection_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('egg_collections');
    }
};
