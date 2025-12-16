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
        Schema::create('poultry_feeds', function (Blueprint $table) {
            $table->id();
            $table->string('feed_code', 50)->unique();
            $table->string('feed_name');
            $table->enum('feed_type', ['starter', 'grower', 'finisher', 'layer_mash', 'pre_layer', 'custom']);
            $table->enum('suitable_for', ['broiler', 'layer', 'both']);
            
            // Supplier Info
            $table->string('supplier_name')->nullable();
            $table->string('supplier_contact')->nullable();
            
            // Nutrition Info
            $table->decimal('protein_percent', 5, 2)->nullable();
            $table->decimal('energy_kcal_per_kg', 8, 2)->nullable();
            $table->decimal('calcium_percent', 5, 2)->nullable();
            $table->decimal('phosphorus_percent', 5, 2)->nullable();
            
            // Pricing
            $table->decimal('cost_per_kg', 10, 2);
            $table->decimal('cost_per_bag', 10, 2)->nullable();
            $table->decimal('bag_weight_kg', 8, 2)->default(50);
            
            // Stock
            $table->decimal('current_stock_kg', 12, 2)->default(0);
            $table->decimal('reorder_level_kg', 10, 2)->default(1000);
            
            // Status
            $table->enum('status', ['active', 'inactive', 'discontinued'])->default('active');
            
            // Formulation (for custom feeds)
            $table->text('formulation_details')->nullable();
            $table->json('ingredients')->nullable();
            
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('feed_type');
            $table->index('suitable_for');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poultry_feeds');
    }
};
