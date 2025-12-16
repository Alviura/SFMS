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
        // Make age_in_days nullable since controller may not always provide it
        DB::statement('ALTER TABLE vaccination_schedules MODIFY COLUMN age_in_days INT NULL');

        // Check if columns exist before adding/renaming
        $columns = DB::select('DESCRIBE vaccination_schedules');
        $columnNames = array_column($columns, 'Field');

        // Add disease_target if it doesn't exist
        if (!in_array('disease_target', $columnNames)) {
            Schema::table('vaccination_schedules', function (Blueprint $table) {
                $table->string('disease_target')->nullable()->after('vaccine_name');
            });
        }

        // Add completion-related columns if they don't exist
        if (!in_array('actual_vaccination_date', $columnNames)) {
            Schema::table('vaccination_schedules', function (Blueprint $table) {
                $table->date('actual_vaccination_date')->nullable()->after('completion_date');
            });
        }
        if (!in_array('completed_by', $columnNames)) {
            Schema::table('vaccination_schedules', function (Blueprint $table) {
                $table->unsignedBigInteger('completed_by')->nullable()->after('created_by');
                $table->foreign('completed_by')->references('id')->on('users')->onDelete('set null');
            });
        }
        if (!in_array('completion_notes', $columnNames)) {
            Schema::table('vaccination_schedules', function (Blueprint $table) {
                $table->text('completion_notes')->nullable()->after('notes');
            });
        }

        // Rename columns if they still have old names
        if (in_array('dosage_per_bird', $columnNames)) {
            DB::statement('ALTER TABLE vaccination_schedules CHANGE dosage_per_bird dosage VARCHAR(100) NULL');
        }
        if (in_array('batch_number', $columnNames)) {
            DB::statement('ALTER TABLE vaccination_schedules CHANGE batch_number vaccine_batch_number VARCHAR(100) NULL');
        }
        if (in_array('manufacturer', $columnNames)) {
            DB::statement('ALTER TABLE vaccination_schedules CHANGE manufacturer vaccine_manufacturer VARCHAR(255) NULL');
        }
        if (in_array('expiry_date', $columnNames)) {
            DB::statement('ALTER TABLE vaccination_schedules CHANGE expiry_date vaccine_expiry_date DATE NULL');
        }
        if (in_array('total_birds_vaccinated', $columnNames)) {
            DB::statement('ALTER TABLE vaccination_schedules CHANGE total_birds_vaccinated number_of_birds INT NULL');
        }
        if (in_array('supervised_by', $columnNames)) {
            DB::statement('ALTER TABLE vaccination_schedules CHANGE supervised_by veterinarian_name VARCHAR(255) NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove completion-related columns
        Schema::table('vaccination_schedules', function (Blueprint $table) {
            $table->dropForeign(['completed_by']);
            $table->dropColumn(['actual_vaccination_date', 'completed_by', 'completion_notes']);
        });

        // Reverse column renames
        DB::statement('ALTER TABLE vaccination_schedules CHANGE dosage dosage_per_bird VARCHAR(100) NULL');
        DB::statement('ALTER TABLE vaccination_schedules CHANGE vaccine_batch_number batch_number VARCHAR(100) NULL');
        DB::statement('ALTER TABLE vaccination_schedules CHANGE vaccine_manufacturer manufacturer VARCHAR(255) NULL');
        DB::statement('ALTER TABLE vaccination_schedules CHANGE vaccine_expiry_date expiry_date DATE NULL');
        DB::statement('ALTER TABLE vaccination_schedules CHANGE number_of_birds total_birds_vaccinated INT NULL');
        DB::statement('ALTER TABLE vaccination_schedules CHANGE veterinarian_name supervised_by VARCHAR(255) NULL');

        // Remove added field
        Schema::table('vaccination_schedules', function (Blueprint $table) {
            $table->dropColumn('disease_target');
        });

        // Make age_in_days required again
        DB::statement('ALTER TABLE vaccination_schedules MODIFY COLUMN age_in_days INT NOT NULL');
    }
};
