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
        Schema::create('crop_plantings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->constrained()->onDelete('cascade');
            $table->foreignId('crop_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the planting');
            $table->string('planting_id')->unique()->comment('Unique identifier for the planting');
            $table->enum('status', ['planned', 'active', 'harvested', 'failed', 'abandoned'])->default('planned');
            $table->date('planting_date');
            $table->date('expected_harvest_date')->nullable();
            $table->decimal('planted_area', 10, 2)->comment('Area planted in acres/hectares');
            $table->enum('area_unit', ['acre', 'hectare'])->default('acre');
            $table->decimal('seed_quantity', 10, 2)->nullable();
            $table->string('seed_unit')->nullable()->comment('Unit of measurement for seeds (e.g., kg, bags)');
            $table->decimal('seed_cost', 10, 2)->nullable();
            $table->string('seed_source')->nullable();
            $table->string('seed_variety')->nullable();
            $table->text('planting_method')->nullable();
            $table->decimal('plant_spacing', 10, 2)->nullable()->comment('Spacing between plants in cm');
            $table->decimal('row_spacing', 10, 2)->nullable()->comment('Spacing between rows in cm');
            $table->text('notes')->nullable();
            $table->string('image_path')->nullable()->comment('Path to uploaded image');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crop_plantings');
    }
};
