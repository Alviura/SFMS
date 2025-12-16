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
        Schema::create('field_inputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->constrained()->onDelete('cascade');
            $table->foreignId('crop_planting_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained()->comment('Employee who applied the input');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the input');
            $table->enum('input_type', [
                'fertilizer', 
                'pesticide', 
                'herbicide', 
                'fungicide', 
                'seed', 
                'water', 
                'manure', 
                'lime', 
                'other'
            ])->default('other');
            $table->string('input_name');
            $table->text('description')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('batch_number')->nullable();
            $table->date('application_date');
            $table->decimal('quantity', 10, 2);
            $table->string('unit')->comment('Unit of measurement (e.g., kg, liters)');
            $table->decimal('cost_per_unit', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->decimal('area_covered', 10, 2)->nullable()->comment('Area covered in acres/hectares');
            $table->enum('area_unit', ['acre', 'hectare'])->default('acre');
            $table->decimal('application_rate', 10, 2)->nullable()->comment('Application rate per acre/hectare');
            $table->string('application_method')->nullable();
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
        Schema::dropIfExists('field_inputs');
    }
};
