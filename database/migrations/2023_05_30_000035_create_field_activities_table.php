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
        Schema::create('field_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->constrained()->onDelete('cascade');
            $table->foreignId('crop_planting_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained()->comment('Employee who performed the activity');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the activity');
            $table->enum('activity_type', [
                'land_preparation', 
                'planting', 
                'fertilizer_application', 
                'pesticide_application', 
                'weeding', 
                'irrigation', 
                'pruning', 
                'harvesting', 
                'monitoring', 
                'other'
            ])->default('other');
            $table->string('activity_name');
            $table->text('description');
            $table->date('activity_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->decimal('area_covered', 10, 2)->nullable()->comment('Area covered in acres/hectares');
            $table->enum('area_unit', ['acre', 'hectare'])->default('acre');
            $table->decimal('labor_hours', 10, 2)->nullable();
            $table->decimal('labor_cost', 10, 2)->nullable();
            $table->decimal('equipment_cost', 10, 2)->nullable();
            $table->decimal('material_cost', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->enum('status', ['planned', 'in_progress', 'completed', 'cancelled'])->default('planned');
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
        Schema::dropIfExists('field_activities');
    }
};
