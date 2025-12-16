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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            
            // Product
            $table->enum('product_type', ['eggs_grade_a', 'eggs_grade_b', 'eggs_grade_c', 'live_broiler', 'live_layer', 'dressed_chicken', 'other']);
            $table->string('product_description')->nullable();
            
            // Source
            $table->unsignedBigInteger('batch_id')->nullable()->comment('Source batch if applicable');
            $table->unsignedBigInteger('inventory_id')->nullable()->comment('Inventory item if applicable');
            
            // Quantity
            $table->decimal('quantity', 10, 2);
            $table->string('unit_of_measure', 50);
            
            // Pricing
            $table->decimal('unit_price', 10, 2);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('line_total', 12, 2);
            
            // Fulfillment
            $table->decimal('quantity_fulfilled', 10, 2)->default(0);
            $table->enum('fulfillment_status', ['pending', 'partial', 'complete'])->default('pending');
            
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('order_id')->references('id')->on('poultry_orders')->onDelete('cascade');
            $table->foreign('batch_id')->references('id')->on('poultry_batches')->onDelete('set null');
            $table->foreign('inventory_id')->references('id')->on('poultry_inventory')->onDelete('set null');

            // Indexes
            $table->index('product_type');
            $table->index('fulfillment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
