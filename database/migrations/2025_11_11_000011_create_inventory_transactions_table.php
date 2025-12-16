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
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventory_id');
            $table->enum('transaction_type', ['receipt', 'issuance', 'adjustment', 'transfer', 'return']);
            $table->date('transaction_date');
            
            // Quantity
            $table->decimal('quantity', 12, 2);
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('total_cost', 12, 2)->nullable();
            
            // Balance
            $table->decimal('quantity_before', 12, 2)->nullable();
            $table->decimal('quantity_after', 12, 2)->nullable();
            
            // Reference
            $table->string('reference_type', 100)->nullable()->comment('e.g., batch_id, supplier_invoice, etc.');
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_number', 100)->nullable();
            
            // From/To (for transfers)
            $table->unsignedBigInteger('from_warehouse_id')->nullable();
            $table->unsignedBigInteger('to_warehouse_id')->nullable();
            
            // Personnel
            $table->unsignedBigInteger('performed_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('inventory_id')->references('id')->on('poultry_inventory')->onDelete('restrict');
            $table->foreign('from_warehouse_id')->references('id')->on('poultry_warehouses')->onDelete('set null');
            $table->foreign('to_warehouse_id')->references('id')->on('poultry_warehouses')->onDelete('set null');
            $table->foreign('performed_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('transaction_date');
            $table->index('transaction_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
