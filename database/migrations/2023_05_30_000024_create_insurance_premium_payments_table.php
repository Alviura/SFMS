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
        Schema::create('insurance_premium_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('policy_id')->constrained('insurance_policies')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the payment');
            $table->string('payment_id')->unique();
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['cash', 'bank_transfer', 'check', 'mobile_money'])->default('cash');
            $table->string('reference_number')->nullable();
            $table->date('payment_date');
            $table->date('coverage_start_date');
            $table->date('coverage_end_date');
            $table->enum('status', ['pending', 'completed', 'failed'])->default('completed');
            $table->string('receipt_path')->nullable()->comment('Path to uploaded receipt');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insurance_premium_payments');
    }
};
