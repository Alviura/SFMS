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
        Schema::create('milk_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cow_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the milk record');
            $table->enum('session', ['morning', 'afternoon', 'evening']);
            $table->decimal('quantity', 8, 2)->comment('Quantity in liters');
            $table->decimal('fat_percentage', 5, 2)->nullable();
            $table->decimal('snf_percentage', 5, 2)->nullable()->comment('Solids-Not-Fat percentage');
            $table->decimal('protein_percentage', 5, 2)->nullable();
            $table->integer('somatic_cell_count')->nullable();
            $table->decimal('temperature', 5, 2)->nullable()->comment('Temperature in Celsius');
            $table->boolean('is_contaminated')->default(false);
            $table->string('milker_name')->nullable();
            $table->date('record_date');
            $table->time('record_time');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('milk_records');
    }
};
