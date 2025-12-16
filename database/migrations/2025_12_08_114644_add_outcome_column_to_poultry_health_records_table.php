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
        Schema::table('poultry_health_records', function (Blueprint $table) {
            // Add outcome column (used in the view)
            $table->enum('outcome', ['recovered', 'recovering', 'died', 'ongoing'])->nullable()->after('resolution_status');
            
            // Add missing columns that the view expects
            $table->string('disease_condition')->nullable()->after('disease_name');
            $table->integer('birds_affected')->nullable()->after('affected_birds');
            $table->integer('mortality_count')->nullable()->after('birds_culled');
            $table->text('treatment_given')->nullable()->after('treatment');
            $table->string('administration_route')->nullable()->after('administration_method');
            $table->integer('treatment_duration_days')->nullable()->after('withdrawal_period_days');
            $table->decimal('cost', 10, 2)->nullable()->after('treatment_cost');
            $table->date('next_followup_date')->nullable()->after('follow_up_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('poultry_health_records', function (Blueprint $table) {
            $table->dropColumn([
                'outcome',
                'disease_condition',
                'birds_affected',
                'mortality_count',
                'treatment_given',
                'administration_route',
                'treatment_duration_days',
                'cost',
                'next_followup_date'
            ]);
        });
    }
};
