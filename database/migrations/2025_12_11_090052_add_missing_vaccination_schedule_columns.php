<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if columns exist before adding them
        $columns = collect(DB::select('DESCRIBE vaccination_schedules'))->pluck('Field')->toArray();

        Schema::table('vaccination_schedules', function (Blueprint $table) use ($columns) {
            if (!in_array('actual_vaccination_date', $columns)) {
                $table->date('actual_vaccination_date')->nullable()->after('completion_date');
            }
            if (!in_array('completed_by', $columns)) {
                $table->unsignedBigInteger('completed_by')->nullable()->after('created_by');
                $table->foreign('completed_by')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vaccination_schedules', function (Blueprint $table) {
            //
        });
    }
};
