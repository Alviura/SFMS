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
        Schema::create('poultry_inventory', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('warehouse_id');
            $table->string('item_code', 50)->unique();
            $table->string('item_name');
            $table->enum('category', ['feed', 'medication', 'vaccine', 'equipment', 'packaging', 'cleaning', 'other']);
            
            // Quantity
            $table->decimal('current_quantity', 12, 2);
            $table->string('unit_of_measure', 50);
            $table->decimal('reorder_level', 10, 2)->nullable();
            $table->decimal('reorder_quantity', 10, 2)->nullable();
            
            // Pricing
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('total_value', 12, 2)->nullable();
            $table->enum('valuation_method', ['FIFO', 'LIFO', 'weighted_average'])->default('weighted_average');
            
            // Supplier
            $table->string('supplier_name')->nullable();
            $table->string('supplier_contact')->nullable();
            
            // Tracking
            $table->string('batch_number', 100)->nullable();
            $table->date('manufacture_date')->nullable();
            $table->date('expiry_date')->nullable();
            
            // Status
            $table->enum('status', ['in_stock', 'low_stock', 'out_of_stock', 'expired'])->default('in_stock');
            
            // Storage
            $table->string('storage_location')->nullable();
            $table->text('storage_conditions')->nullable();
            
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('warehouse_id')->references('id')->on('poultry_warehouses')->onDelete('restrict');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('category');
            $table->index('status');
            $table->index('expiry_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poultry_inventory');
    }
};
