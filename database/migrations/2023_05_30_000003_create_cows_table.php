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
        Schema::create('cows', function (Blueprint $table) {
            $table->id();
            $table->string('tag_id')->unique()->comment('Ear tag or RFID');
            $table->string('name')->nullable();
            $table->string('breed');
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->string('origin')->nullable()->comment('Where the cow was purchased from');
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 10, 2)->nullable();
            $table->integer('parity')->default(0)->comment('Number of calvings');
            $table->decimal('current_weight', 8, 2)->nullable()->comment('Weight in kg');
            $table->enum('status', ['active', 'sold', 'deceased'])->default('active');
            $table->enum('reproductive_status', ['open', 'pregnant', 'lactating', 'dry'])->default('open');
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
        Schema::dropIfExists('cows');
    }
};
