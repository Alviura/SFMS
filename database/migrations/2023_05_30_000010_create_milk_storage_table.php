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
        Schema::create('milk_storage', function (Blueprint $table) {
            $table->id();
            $table->string('tank_id')->unique();
            $table->string('tank_name');
            $table->decimal('capacity', 10, 2)->comment('Capacity in liters');
            $table->decimal('current_volume', 10, 2)->default(0)->comment('Current volume in liters');
            $table->decimal('temperature', 5, 2)->nullable()->comment('Temperature in Celsius');
            $table->date('last_cleaning_date')->nullable();
            $table->string('cleaned_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('milk_storage');
    }
};
