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
        Schema::create('poultry_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('customer_id');
            $table->date('invoice_date');
            $table->date('due_date')->nullable();
            
            // Amounts
            $table->decimal('subtotal', 12, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->decimal('balance_due', 12, 2);
            
            // Payment
            $table->enum('payment_status', ['unpaid', 'partial', 'paid', 'overdue'])->default('unpaid');
            $table->enum('payment_method', ['cash', 'bank_transfer', 'mobile_money', 'credit', 'mixed'])->nullable();
            
            // Tax
            $table->boolean('tax_inclusive')->default(false);
            $table->decimal('tax_rate', 5, 2)->default(0);
            
            // Status
            $table->enum('invoice_status', ['draft', 'sent', 'paid', 'cancelled', 'refunded'])->default('draft');
            
            // Personnel
            $table->unsignedBigInteger('generated_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('order_id')->references('id')->on('poultry_orders')->onDelete('restrict');
            $table->foreign('customer_id')->references('id')->on('poultry_customers')->onDelete('restrict');
            $table->foreign('generated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('invoice_date');
            $table->index('due_date');
            $table->index('payment_status');
            $table->index('invoice_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poultry_invoices');
    }
};
