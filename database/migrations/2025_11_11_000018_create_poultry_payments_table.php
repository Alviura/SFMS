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
        Schema::create('poultry_payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number', 50)->unique();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->date('payment_date');
            
            // Amount
            $table->decimal('payment_amount', 12, 2);
            
            // Payment Details
            $table->enum('payment_method', ['cash', 'bank_transfer', 'mobile_money', 'cheque', 'other']);
            $table->string('reference_number', 100)->nullable();
            $table->string('bank_name')->nullable();
            $table->string('cheque_number', 100)->nullable();
            
            // Allocation
            $table->decimal('allocated_amount', 12, 2)->nullable();
            $table->decimal('unallocated_amount', 12, 2)->nullable();
            
            // Status
            $table->enum('payment_status', ['pending', 'cleared', 'bounced', 'reversed'])->default('cleared');
            
            // Personnel
            $table->unsignedBigInteger('received_by');
            $table->unsignedBigInteger('verified_by')->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('customer_id')->references('id')->on('poultry_customers')->onDelete('restrict');
            $table->foreign('invoice_id')->references('id')->on('poultry_invoices')->onDelete('set null');
            $table->foreign('received_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('payment_date');
            $table->index('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poultry_payments');
    }
};
