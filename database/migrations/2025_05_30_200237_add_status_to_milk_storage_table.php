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
            $table->string('status')->default('in_storage')->after('current_volume');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('milk_storage', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
