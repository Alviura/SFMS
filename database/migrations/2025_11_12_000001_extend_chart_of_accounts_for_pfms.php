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
        // Add PFMS-specific fields to chart_of_accounts table if needed
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            if (!Schema::hasColumn('chart_of_accounts', 'is_pfms_account')) {
                $table->boolean('is_pfms_account')->default(false);
                $table->string('pfms_category')->nullable()
                    ->comment('Categories: revenue, feed_cost, medication_cost, labor_cost, inventory, payable, receivable');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            if (Schema::hasColumn('chart_of_accounts', 'is_pfms_account')) {
                $table->dropColumn(['is_pfms_account', 'pfms_category']);
            }
        });
    }
};
