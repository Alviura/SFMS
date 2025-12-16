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
        Schema::create('inseminations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cow_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the insemination');
            $table->string('bull_id')->nullable()->comment('Bull ID or semen code');
            $table->string('bull_name')->nullable();
            $table->string('bull_breed')->nullable();
            $table->enum('method', ['natural', 'artificial'])->default('artificial');
            $table->string('technician_name')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->date('insemination_date');
            $table->date('heat_date')->nullable();
            $table->date('expected_pregnancy_check_date')->nullable();
            $table->date('expected_calving_date')->nullable();
            $table->enum('status', ['pending', 'successful', 'failed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inseminations');
    }
};
