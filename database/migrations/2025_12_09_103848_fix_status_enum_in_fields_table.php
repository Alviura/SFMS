<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update enum values
        DB::statement("ALTER TABLE fields MODIFY COLUMN status ENUM('active', 'fallow', 'in preparation', 'inactive') NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        // Revert to old enum values (if needed)
        DB::statement("ALTER TABLE fields MODIFY COLUMN status ENUM('active', 'fallow', 'preparation', 'planted', 'harvested', 'inactive') NOT NULL DEFAULT 'active'");
    }
};
