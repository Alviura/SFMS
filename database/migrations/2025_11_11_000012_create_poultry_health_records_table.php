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
        Schema::create('poultry_health_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->date('record_date');
            $table->enum('record_type', ['vaccination', 'medication', 'disease', 'inspection']);
            
            // Health Details
            $table->string('disease_name')->nullable();
            $table->text('symptoms')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('treatment')->nullable();
            
            // Medication Details
            $table->string('medication_name')->nullable();
            $table->string('dosage', 100)->nullable();
            $table->string('administration_method', 100)->nullable();
            $table->integer('withdrawal_period_days')->nullable();
            
            // Vaccination Details
            $table->string('vaccine_name')->nullable();
            $table->string('vaccination_method', 100)->nullable();
            
            // Impact
            $table->integer('affected_birds')->nullable();
            $table->integer('birds_treated')->nullable();
            $table->integer('birds_culled')->nullable();
            
            // Cost
            $table->decimal('treatment_cost', 10, 2)->nullable();
            
            // Personnel
            $table->string('veterinarian_name')->nullable();
            $table->unsignedBigInteger('recorded_by');
            
            // Follow-up
            $table->boolean('follow_up_required')->default(false);
            $table->date('follow_up_date')->nullable();
            $table->enum('resolution_status', ['ongoing', 'resolved', 'chronic'])->default('ongoing');
            
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('batch_id')->references('id')->on('poultry_batches')->onDelete('cascade');
            $table->foreign('recorded_by')->references('id')->on('users')->onDelete('restrict');

            // Indexes
            $table->index('record_date');
            $table->index('record_type');
            $table->index(['batch_id', 'record_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poultry_health_records');
    }
};
