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
        Schema::create('fields', function (Blueprint $table) {
            $table->id();
            $table->string('field_id')->unique()->comment('Unique identifier for the field');
            $table->string('name');
            $table->decimal('size', 10, 2)->comment('Size in acres/hectares');
            $table->enum('size_unit', ['acre', 'hectare'])->default('acre');
            $table->enum('status', ['active', 'fallow', 'preparation', 'planted', 'harvested', 'inactive'])->default('active');
            $table->string('location')->nullable();
            $table->text('coordinates')->nullable()->comment('GPS coordinates or polygon data');
            $table->enum('soil_type', ['clay', 'sandy', 'loam', 'silt', 'peat', 'chalk', 'mixed'])->nullable();
            $table->decimal('ph_level', 4, 2)->nullable()->comment('Soil pH level');
            $table->text('soil_analysis')->nullable()->comment('Detailed soil analysis results');
            $table->boolean('has_irrigation')->default(false);
            $table->enum('irrigation_type', ['drip', 'sprinkler', 'flood', 'center_pivot', 'none'])->default('none');
            $table->text('notes')->nullable();
            $table->string('image_path')->nullable()->comment('Path to uploaded image');
            $table->foreignId('user_id')->constrained()->comment('User who created the field');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fields');
    }
};
