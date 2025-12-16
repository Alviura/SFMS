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
        // Update existing records to match new enum values
        DB::statement("UPDATE production_cycles SET status = 'planned' WHERE status = 'planning'");
        DB::statement("UPDATE production_cycles SET status = 'cancelled' WHERE status = 'archived'");

        // Change the enum definition
        DB::statement("ALTER TABLE production_cycles MODIFY COLUMN status ENUM('planned', 'active', 'completed', 'cancelled') DEFAULT 'planned'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert the enum values back
        DB::statement("UPDATE production_cycles SET status = 'planning' WHERE status = 'planned'");
        DB::statement("UPDATE production_cycles SET status = 'archived' WHERE status = 'cancelled'");

        // Revert the enum definition
        DB::statement("ALTER TABLE production_cycles MODIFY COLUMN status ENUM('planning', 'active', 'completed', 'archived') DEFAULT 'planning'");
    }
};
