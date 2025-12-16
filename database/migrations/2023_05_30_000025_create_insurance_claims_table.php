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
        Schema::create('insurance_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('policy_id')->constrained('insurance_policies')->onDelete('cascade');
            $table->foreignId('provider_id')->constrained('insurance_providers')->onDelete('cascade');
            $table->foreignId('cow_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who filed the claim');
            $table->foreignId('employee_id')->nullable()->constrained()->comment('Employee assigned to handle the claim');
            $table->string('claim_number')->unique();
            $table->enum('claim_type', ['death', 'theft', 'disease', 'calving', 'other'])->default('other');
            $table->text('incident_description');
            $table->date('incident_date');
            $table->enum('status', ['draft', 'filed', 'under_review', 'approved', 'rejected', 'settled'])->default('draft');
            $table->decimal('claimed_amount', 10, 2);
            $table->decimal('settlement_amount', 10, 2)->nullable();
            $table->date('settlement_date')->nullable();
            $table->string('vet_certificate_path')->nullable()->comment('Path to uploaded vet certificate');
            $table->string('post_mortem_report_path')->nullable()->comment('Path to uploaded post-mortem report');
            $table->string('police_report_path')->nullable()->comment('Path to uploaded police report (for theft)');
            $table->string('images_path')->nullable()->comment('Path to uploaded images');
            $table->text('insurer_remarks')->nullable();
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
        Schema::dropIfExists('insurance_claims');
    }
};
