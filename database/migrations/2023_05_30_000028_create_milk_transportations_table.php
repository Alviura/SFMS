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
        Schema::create('milk_transportations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained()->comment('Driver/employee assigned');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the transportation');
            $table->string('transportation_id')->unique();
            $table->decimal('quantity', 10, 2)->comment('Quantity in liters');
            $table->string('origin')->comment('Where the milk was picked up from');
            $table->string('destination')->comment('Where the milk was delivered to');
            $table->string('route_taken')->nullable();
            $table->decimal('temperature', 5, 2)->nullable()->comment('Temperature in Celsius');
            $table->enum('milk_type', ['raw', 'chilled', 'pasteurized'])->default('raw');
            $table->enum('status', ['scheduled', 'in_progress', 'successful', 'partial', 'failed'])->default('scheduled');
            $table->decimal('delivered_quantity', 10, 2)->nullable()->comment('Actual quantity delivered');
            $table->text('failure_reason')->nullable();
            $table->date('transportation_date');
            $table->time('departure_time');
            $table->time('arrival_time')->nullable();
            $table->decimal('distance', 10, 2)->nullable()->comment('Distance in kilometers');
            $table->decimal('fuel_used', 10, 2)->nullable()->comment('Fuel used in liters');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('milk_transportations');
    }
};
