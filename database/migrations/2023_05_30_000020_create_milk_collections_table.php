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
        Schema::create('milk_collections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('milk_suppliers')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the collection');
            $table->foreignId('storage_id')->nullable()->constrained('milk_storage')->onDelete('set null');
            $table->string('collection_id')->unique();
            $table->decimal('quantity', 10, 2)->comment('Quantity in liters');
            $table->decimal('fat_percentage', 5, 2)->nullable();
            $table->decimal('snf_percentage', 5, 2)->nullable()->comment('Solids-Not-Fat percentage');
            $table->decimal('density', 5, 2)->nullable();
            $table->decimal('price_per_liter', 10, 2);
            $table->decimal('total_value', 10, 2);
            $table->decimal('rejected_quantity', 10, 2)->default(0);
            $table->string('rejection_reason')->nullable();
            $table->enum('payment_status', ['pending', 'partial', 'paid'])->default('pending');
            $table->string('collection_center')->nullable();
            $table->string('collection_route')->nullable();
            $table->string('collector_name')->nullable();
            $table->date('collection_date');
            $table->time('collection_time');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('milk_collections');
    }
};
