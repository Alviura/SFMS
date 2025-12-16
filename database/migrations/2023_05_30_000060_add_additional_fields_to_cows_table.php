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
        Schema::table('cows', function (Blueprint $table) {
            $table->string('purchase_from')->nullable()->after('purchase_price');
            $table->string('color')->nullable()->after('purchase_from');
            $table->decimal('weight_at_birth', 8, 2)->nullable()->after('color');
            $table->string('dam_id')->nullable()->after('current_weight');
            $table->string('sire_id')->nullable()->after('dam_id');
            $table->foreignId('created_by')->nullable()->after('notes')->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cows', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropColumn(['purchase_from', 'color', 'weight_at_birth', 'dam_id', 'sire_id', 'created_by']);
        });
    }
};
