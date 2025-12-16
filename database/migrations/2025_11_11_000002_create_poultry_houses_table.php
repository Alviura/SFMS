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
        Schema::create('poultry_houses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('farm_id');
            $table->string('name');
            $table->string('house_number', 50);
            $table->integer('capacity');
            $table->integer('current_occupancy')->default(0);
            $table->enum('house_type', ['broiler', 'layer', 'brooding', 'growing']);
            $table->decimal('length', 8, 2)->nullable();
            $table->decimal('width', 8, 2)->nullable();
            $table->decimal('height', 8, 2)->nullable();
            $table->decimal('area', 10, 2)->nullable();
            $table->integer('number_of_sections')->default(1);
            $table->enum('ventilation_type', ['natural', 'mechanical', 'hybrid'])->nullable();
            $table->enum('feeding_system', ['manual', 'automatic', 'semi-automatic'])->nullable();
            $table->enum('watering_system', ['manual', 'nipple', 'bell_drinker'])->nullable();
            $table->enum('status', ['available', 'occupied', 'maintenance', 'cleaning'])->default('available');
            $table->date('last_cleaning_date')->nullable();
            $table->date('last_disinfection_date')->nullable();
            $table->text('equipment_details')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('farm_id')->references('id')->on('poultry_farms')->onDelete('cascade');

            // Indexes
            $table->unique(['farm_id', 'house_number']);
            $table->index('house_type');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poultry_houses');
    }
};
