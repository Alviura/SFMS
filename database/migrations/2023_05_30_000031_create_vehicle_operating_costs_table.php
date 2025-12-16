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
        Schema::create('vehicle_operating_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the cost');
            $table->enum('cost_type', [
                'insurance', 
                'license', 
                'permit', 
                'tax', 
                'parking', 
                'toll', 
                'fine', 
                'driver_allowance', 
                'other'
            ])->default('other');
            $table->string('cost_name');
            $table->text('description');
            $table->decimal('amount', 10, 2);
            $table->date('cost_date');
            $table->date('expiry_date')->nullable()->comment('For recurring costs like insurance, license, etc.');
            $table->boolean('is_recurring')->default(false);
            $table->enum('recurrence_period', ['monthly', 'quarterly', 'semi_annually', 'annually'])->nullable();
            $table->string('payment_method')->nullable();
            $table->string('receipt_number')->nullable();
            $table->string('receipt_path')->nullable()->comment('Path to uploaded receipt');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_operating_costs');
    }
};
