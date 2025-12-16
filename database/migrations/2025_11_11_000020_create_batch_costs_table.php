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
        Schema::create('batch_costs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->date('cost_date');
            
            // Direct Costs
            $table->decimal('chick_cost', 12, 2)->default(0);
            $table->decimal('feed_cost', 12, 2)->default(0);
            $table->decimal('medication_cost', 12, 2)->default(0);
            $table->decimal('vaccination_cost', 12, 2)->default(0);
            
            // Labor Costs
            $table->decimal('labor_cost', 10, 2)->default(0);
            
            // Overhead Costs
            $table->decimal('utilities_cost', 10, 2)->default(0);
            $table->decimal('equipment_depreciation', 10, 2)->default(0);
            $table->decimal('building_depreciation', 10, 2)->default(0);
            $table->decimal('maintenance_cost', 10, 2)->default(0);
            $table->decimal('transport_cost', 10, 2)->default(0);
            $table->decimal('other_overhead', 10, 2)->default(0);
            
            // Total
            $table->decimal('total_direct_cost', 12, 2)->default(0);
            $table->decimal('total_overhead_cost', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            
            // Per Unit
            $table->decimal('cost_per_bird', 10, 2)->nullable();
            $table->decimal('cost_per_kg', 10, 2)->nullable();
            
            // Recording
            $table->unsignedBigInteger('calculated_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('batch_id')->references('id')->on('poultry_batches')->onDelete('cascade');
            $table->foreign('calculated_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->unique(['batch_id', 'cost_date']);
            $table->index('cost_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_costs');
    }
};
