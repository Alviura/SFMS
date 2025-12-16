<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('feeds', function (Blueprint $table) {
            $table->string('unit')->after('description')->default('kg');
            $table->decimal('cost_per_unit', 10, 2)->after('unit')->nullable();
            $table->decimal('current_quantity', 10, 2)->after('cost_per_unit')->default(0);
            $table->decimal('minimum_quantity', 10, 2)->after('current_quantity')->default(0);
            $table->string('storage_location')->after('minimum_quantity')->nullable();
            $table->json('nutritional_value')->after('fiber_percentage')->nullable();
            $table->foreignId('created_by')->after('notes')->nullable()->constrained('users');
        });
        
        // For MariaDB, we need to use raw SQL for renaming columns
        DB::statement('ALTER TABLE feeds CHANGE quantity_in_stock old_quantity_in_stock DECIMAL(10,2) DEFAULT 0');
        DB::statement('ALTER TABLE feeds CHANGE price_per_kg old_price_per_kg DECIMAL(10,2) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // For MariaDB, we need to use raw SQL for renaming columns back
        DB::statement('ALTER TABLE feeds CHANGE old_quantity_in_stock quantity_in_stock DECIMAL(10,2) DEFAULT 0');
        DB::statement('ALTER TABLE feeds CHANGE old_price_per_kg price_per_kg DECIMAL(10,2) NULL');
        
        Schema::table('feeds', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropColumn([
                'unit',
                'cost_per_unit',
                'current_quantity',
                'minimum_quantity',
                'storage_location',
                'nutritional_value',
                'created_by'
            ]);
        });
    }
};
