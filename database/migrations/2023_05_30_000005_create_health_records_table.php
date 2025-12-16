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
        Schema::create('health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cow_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the health record');
            $table->string('record_type')->comment('Vaccination, Treatment, Deworming, etc.');
            $table->string('diagnosis')->nullable();
            $table->string('treatment')->nullable();
            $table->string('medication')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->string('vet_name')->nullable();
            $table->date('record_date');
            $table->date('follow_up_date')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
