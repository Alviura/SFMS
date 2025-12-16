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
        Schema::create('crops', function (Blueprint $table) {
            $table->id();
            $table->string('crop_id')->unique()->comment('Unique identifier for the crop');
            $table->string('name');
            $table->string('scientific_name')->nullable();
            $table->enum('category', [
                'cereal', 
                'legume', 
                'vegetable', 
                'fruit', 
                'root', 
                'tuber', 
                'forage', 
                'fiber', 
                'oil', 
                'sugar', 
                'other'
            ])->default('other');
            $table->enum('type', ['annual', 'perennial', 'biennial'])->default('annual');
            $table->integer('growing_days_min')->nullable()->comment('Minimum days to maturity');
            $table->integer('growing_days_max')->nullable()->comment('Maximum days to maturity');
            $table->text('planting_instructions')->nullable();
            $table->text('harvesting_instructions')->nullable();
            $table->text('description')->nullable();
            $table->decimal('expected_yield_min', 10, 2)->nullable()->comment('Minimum expected yield per acre/hectare');
            $table->decimal('expected_yield_max', 10, 2)->nullable()->comment('Maximum expected yield per acre/hectare');
            $table->string('yield_unit')->nullable()->comment('Unit of measurement for yield (e.g., kg, tons)');
            $table->decimal('water_requirement', 10, 2)->nullable()->comment('Water requirement in mm');
            $table->decimal('optimal_temperature_min', 5, 2)->nullable()->comment('Minimum optimal temperature in Celsius');
            $table->decimal('optimal_temperature_max', 5, 2)->nullable()->comment('Maximum optimal temperature in Celsius');
            $table->decimal('optimal_ph_min', 4, 2)->nullable()->comment('Minimum optimal pH level');
            $table->decimal('optimal_ph_max', 4, 2)->nullable()->comment('Maximum optimal pH level');
            $table->text('nutrient_requirements')->nullable();
            $table->text('pest_disease_info')->nullable();
            $table->string('image_path')->nullable()->comment('Path to uploaded image');
            $table->foreignId('user_id')->constrained()->comment('User who created the crop');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crops');
    }
};
