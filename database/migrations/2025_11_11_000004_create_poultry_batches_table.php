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
        Schema::create('poultry_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_number', 50)->unique();
            $table->unsignedBigInteger('cycle_id');
            $table->unsignedBigInteger('farm_id');
            $table->unsignedBigInteger('house_id');
            
            // Batch Details
            $table->enum('batch_type', ['broiler', 'layer']);
            $table->string('breed', 100);
            $table->string('source')->nullable();
            $table->string('supplier_name')->nullable();
            
            // Quantity
            $table->integer('initial_quantity');
            $table->integer('current_quantity');
            
            // Dates
            $table->date('placement_date');
            $table->date('expected_harvest_date')->nullable();
            $table->date('actual_harvest_date')->nullable();
            $table->integer('age_at_placement')->default(1)->comment('Age in days');
            
            // Costs
            $table->decimal('chick_cost_per_unit', 10, 2)->nullable();
            $table->decimal('total_chick_cost', 12, 2)->nullable();
            
            // Status
            $table->enum('status', ['active', 'harvested', 'sold_out', 'terminated'])->default('active');
            
            // Performance Tracking
            $table->integer('total_mortality')->default(0);
            $table->integer('total_culled')->default(0);
            $table->decimal('mortality_rate', 5, 2)->default(0);
            
            // Additional Info
            $table->text('vaccination_program')->nullable();
            $table->text('notes')->nullable();
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('cycle_id')->references('id')->on('production_cycles')->onDelete('cascade');
            $table->foreign('farm_id')->references('id')->on('poultry_farms')->onDelete('cascade');
            $table->foreign('house_id')->references('id')->on('poultry_houses')->onDelete('restrict');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('batch_type');
            $table->index('status');
            $table->index('placement_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poultry_batches');
    }
};
