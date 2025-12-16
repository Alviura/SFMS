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
        Schema::table('employee_payrolls', function (Blueprint $table) {
            // Modify the status column to include all status options
            $table->enum('status', ['draft', 'pending', 'approved', 'paid', 'cancelled'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_payrolls', function (Blueprint $table) {
            // Revert back to original enum values
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending')->change();
        });
    }
};
