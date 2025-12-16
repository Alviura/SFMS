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
        Schema::create('feeding_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cow_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the feeding');
            $table->foreignId('feed_id')->nullable()->constrained('feeds')->onDelete('set null');
            $table->decimal('quantity', 8, 2)->comment('Quantity in kg');
            $table->enum('feeding_time', ['morning', 'afternoon', 'evening']);
            $table->date('feeding_date');
            $table->boolean('was_consumed')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeding_records');
    }
};
