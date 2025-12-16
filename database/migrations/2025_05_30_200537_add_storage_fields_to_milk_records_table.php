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
        Schema::table('milk_records', function (Blueprint $table) {
            $table->string('storage_status')->default('not_stored')->after('notes');
            $table->foreignId('milk_storage_id')->nullable()->after('storage_status')->constrained('milk_storage')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('milk_records', function (Blueprint $table) {
            $table->dropForeign(['milk_storage_id']);
            $table->dropColumn(['storage_status', 'milk_storage_id']);
        });
    }
};
