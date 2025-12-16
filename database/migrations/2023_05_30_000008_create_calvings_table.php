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
        Schema::create('calvings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dam_id')->constrained('cows')->onDelete('cascade')->comment('Mother cow ID');
            $table->foreignId('insemination_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('user_id')->constrained()->comment('User who recorded the calving');
            $table->date('calving_date');
            $table->enum('calving_ease', ['easy', 'moderate', 'difficult', 'assisted', 'cesarean'])->default('easy');
            $table->enum('calf_gender', ['male', 'female']);
            $table->decimal('calf_weight', 8, 2)->nullable()->comment('Weight in kg');
            $table->string('calf_tag_id')->nullable()->comment('Calf ear tag or RFID');
            $table->boolean('is_alive')->default(true);
            $table->boolean('is_retained_placenta')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calvings');
    }
};
