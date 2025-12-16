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
        Schema::create('vaccination_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->string('vaccine_name');
            $table->date('vaccination_date');
            $table->integer('age_in_days');
            
            // Vaccine Details
            $table->string('vaccine_type', 100)->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('batch_number', 100)->nullable();
            $table->date('expiry_date')->nullable();
            
            // Administration
            $table->string('dosage_per_bird', 100)->nullable();
            $table->enum('administration_method', ['injection', 'oral', 'spray', 'drinking_water']);
            $table->integer('total_birds_vaccinated')->nullable();
            
            // Personnel
            $table->unsignedBigInteger('administered_by')->nullable();
            $table->string('supervised_by')->nullable();
            
            // Cost
            $table->decimal('cost_per_dose', 8, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            
            // Status
            $table->enum('status', ['scheduled', 'completed', 'missed', 'rescheduled'])->default('scheduled');
            $table->date('completion_date')->nullable();
            
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('batch_id')->references('id')->on('poultry_batches')->onDelete('cascade');
            $table->foreign('administered_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('vaccination_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vaccination_schedules');
    }
};
