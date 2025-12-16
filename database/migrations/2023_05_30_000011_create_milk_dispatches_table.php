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
        Schema::create('milk_dispatches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tank_id')->constrained('milk_storage')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the dispatch');
            $table->decimal('quantity', 10, 2)->comment('Quantity in liters');
            $table->string('destination');
            $table->string('transporter_name')->nullable();
            $table->string('transporter_contact')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->decimal('price_per_liter', 10, 2)->nullable();
            $table->decimal('total_price', 10, 2)->nullable();
            $table->enum('payment_status', ['paid', 'pending', 'partial'])->default('pending');
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->date('dispatch_date');
            $table->time('dispatch_time');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('milk_dispatches');
    }
};
