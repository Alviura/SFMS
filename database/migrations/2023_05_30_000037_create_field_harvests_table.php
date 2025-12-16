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
        Schema::create('field_harvests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->constrained()->onDelete('cascade');
            $table->foreignId('crop_planting_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained()->comment('Employee who performed the harvest');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the harvest');
            $table->date('harvest_date');
            $table->decimal('quantity', 10, 2);
            $table->string('unit')->comment('Unit of measurement (e.g., kg, tons)');
            $table->decimal('area_harvested', 10, 2)->nullable()->comment('Area harvested in acres/hectares');
            $table->enum('area_unit', ['acre', 'hectare'])->default('acre');
            $table->enum('quality', ['excellent', 'good', 'average', 'poor', 'damaged'])->default('good');
            $table->decimal('moisture_content', 5, 2)->nullable()->comment('Moisture content in percentage');
            $table->decimal('price_per_unit', 10, 2)->nullable();
            $table->decimal('total_value', 10, 2)->nullable();
            $table->decimal('labor_cost', 10, 2)->nullable();
            $table->decimal('equipment_cost', 10, 2)->nullable();
            $table->decimal('transport_cost', 10, 2)->nullable();
            $table->decimal('other_costs', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->string('storage_location')->nullable();
            $table->string('buyer')->nullable();
            $table->enum('status', ['stored', 'sold', 'processed', 'lost'])->default('stored');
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
        Schema::dropIfExists('field_harvests');
    }
};
