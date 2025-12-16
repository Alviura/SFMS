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
        Schema::create('insurance_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cow_id')->constrained()->onDelete('cascade');
            $table->foreignId('provider_id')->constrained('insurance_providers')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who created the policy');
            $table->string('policy_number')->unique();
            $table->decimal('insured_value', 10, 2);
            $table->enum('coverage_type', ['death', 'theft', 'disease', 'calving', 'comprehensive'])->default('comprehensive');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('premium_amount', 10, 2);
            $table->enum('payment_frequency', ['monthly', 'quarterly', 'semi_annual', 'annual'])->default('annual');
            $table->boolean('is_active')->default(true);
            $table->boolean('auto_renewal')->default(false);
            $table->string('document_path')->nullable()->comment('Path to uploaded policy document');
            $table->string('medical_certificate_path')->nullable()->comment('Path to uploaded medical certificate');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insurance_policies');
    }
};
