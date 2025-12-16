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
        Schema::create('field_weather_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the weather data');
            $table->date('record_date');
            $table->time('record_time')->nullable();
            $table->enum('source', ['manual', 'weather_station', 'api', 'other'])->default('manual');
            $table->string('source_details')->nullable()->comment('Details about the weather data source');
            $table->decimal('temperature', 5, 2)->nullable()->comment('Temperature in Celsius');
            $table->decimal('humidity', 5, 2)->nullable()->comment('Relative humidity in percentage');
            $table->decimal('precipitation', 8, 2)->nullable()->comment('Precipitation in mm');
            $table->decimal('wind_speed', 5, 2)->nullable()->comment('Wind speed in km/h');
            $table->string('wind_direction')->nullable()->comment('Wind direction (N, NE, E, SE, S, SW, W, NW)');
            $table->decimal('pressure', 8, 2)->nullable()->comment('Atmospheric pressure in hPa');
            $table->decimal('solar_radiation', 8, 2)->nullable()->comment('Solar radiation in W/m²');
            $table->decimal('soil_temperature', 5, 2)->nullable()->comment('Soil temperature in Celsius');
            $table->decimal('soil_moisture', 5, 2)->nullable()->comment('Soil moisture in percentage');
            $table->decimal('leaf_wetness', 5, 2)->nullable()->comment('Leaf wetness in percentage');
            $table->decimal('dew_point', 5, 2)->nullable()->comment('Dew point in Celsius');
            $table->decimal('evapotranspiration', 8, 2)->nullable()->comment('Evapotranspiration in mm');
            $table->string('weather_condition')->nullable()->comment('General weather condition (e.g., sunny, cloudy, rainy)');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_weather_records');
    }
};
