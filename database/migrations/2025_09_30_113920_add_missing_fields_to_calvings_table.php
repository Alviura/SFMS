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
        Schema::table('calvings', function (Blueprint $table) {
            $table->string('assisted_by')->nullable()->after('notes');
            $table->text('complications')->nullable()->after('assisted_by');
            $table->enum('calf_status', ['alive', 'stillborn', 'died_after_birth'])->nullable()->after('complications');
            $table->enum('calving_status', ['normal', 'assisted', 'complicated'])->nullable()->after('calf_status');
            $table->decimal('total_cost', 10, 2)->nullable()->after('calving_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('calvings', function (Blueprint $table) {
            $table->dropColumn(['assisted_by', 'complications', 'calf_status', 'calving_status', 'total_cost']);
        });
    }
};
