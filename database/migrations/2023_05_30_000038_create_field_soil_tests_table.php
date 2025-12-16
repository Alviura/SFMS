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
        Schema::create('field_soil_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the soil test');
            $table->date('test_date');
            $table->string('test_id')->unique()->comment('Unique identifier for the soil test');
            $table->string('laboratory')->nullable()->comment('Laboratory that conducted the test');
            $table->string('sample_id')->nullable()->comment('Sample ID assigned by the laboratory');
            $table->decimal('ph_level', 4, 2)->nullable()->comment('pH level of the soil');
            $table->decimal('organic_matter', 5, 2)->nullable()->comment('Organic matter content in percentage');
            $table->decimal('nitrogen', 10, 2)->nullable()->comment('Nitrogen content in ppm or kg/ha');
            $table->decimal('phosphorus', 10, 2)->nullable()->comment('Phosphorus content in ppm or kg/ha');
            $table->decimal('potassium', 10, 2)->nullable()->comment('Potassium content in ppm or kg/ha');
            $table->decimal('calcium', 10, 2)->nullable()->comment('Calcium content in ppm or kg/ha');
            $table->decimal('magnesium', 10, 2)->nullable()->comment('Magnesium content in ppm or kg/ha');
            $table->decimal('sulfur', 10, 2)->nullable()->comment('Sulfur content in ppm or kg/ha');
            $table->decimal('zinc', 10, 2)->nullable()->comment('Zinc content in ppm or kg/ha');
            $table->decimal('manganese', 10, 2)->nullable()->comment('Manganese content in ppm or kg/ha');
            $table->decimal('iron', 10, 2)->nullable()->comment('Iron content in ppm or kg/ha');
            $table->decimal('copper', 10, 2)->nullable()->comment('Copper content in ppm or kg/ha');
            $table->decimal('boron', 10, 2)->nullable()->comment('Boron content in ppm or kg/ha');
            $table->decimal('cec', 10, 2)->nullable()->comment('Cation Exchange Capacity');
            $table->decimal('base_saturation', 5, 2)->nullable()->comment('Base saturation in percentage');
            $table->string('soil_texture')->nullable()->comment('Soil texture (e.g., sandy, loam, clay)');
            $table->decimal('sand_percentage', 5, 2)->nullable()->comment('Sand content in percentage');
            $table->decimal('silt_percentage', 5, 2)->nullable()->comment('Silt content in percentage');
            $table->decimal('clay_percentage', 5, 2)->nullable()->comment('Clay content in percentage');
            $table->decimal('bulk_density', 5, 2)->nullable()->comment('Bulk density in g/cm³');
            $table->decimal('electrical_conductivity', 10, 2)->nullable()->comment('Electrical conductivity in dS/m');
            $table->text('recommendations')->nullable()->comment('Recommendations based on soil test results');
            $table->decimal('cost', 10, 2)->nullable()->comment('Cost of the soil test');
            $table->text('notes')->nullable();
            $table->string('report_file_path')->nullable()->comment('Path to uploaded soil test report file');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_soil_tests');
    }
};
