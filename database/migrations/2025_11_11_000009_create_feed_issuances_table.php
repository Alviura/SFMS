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
        Schema::create('feed_issuances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->unsignedBigInteger('feed_id');
            $table->date('issuance_date');
            
            // Quantity
            $table->decimal('quantity_kg', 10, 2);
            $table->integer('number_of_bags')->nullable();
            
            // Cost
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('total_cost', 12, 2)->nullable();
            
            // Purpose
            $table->enum('feeding_session', ['morning', 'afternoon', 'evening', 'supplementary'])->nullable();
            
            // Warehouse
            $table->unsignedBigInteger('warehouse_id')->nullable();
            
            // Recording
            $table->unsignedBigInteger('issued_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();

            // Foreign keys
            $table->foreign('batch_id')->references('id')->on('poultry_batches')->onDelete('cascade');
            $table->foreign('feed_id')->references('id')->on('poultry_feeds')->onDelete('restrict');
            $table->foreign('warehouse_id')->references('id')->on('poultry_warehouses')->onDelete('set null');
            $table->foreign('issued_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('issuance_date');
            $table->index(['batch_id', 'feed_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feed_issuances');
    }
};
