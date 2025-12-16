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
        Schema::table('milk_storage', function (Blueprint $table) {
            $table->date('storage_date')->after('status')->nullable();
            $table->string('storage_location')->after('storage_date')->nullable();
            $table->string('batch_number')->after('storage_location')->nullable();
            $table->text('quality_test_results')->after('batch_number')->nullable();
            $table->foreignId('user_id')->after('quality_test_results')->nullable()->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('milk_storage', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['storage_date', 'storage_location', 'batch_number', 'quality_test_results', 'user_id']);
        });
    }
};
