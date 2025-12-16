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
        Schema::table('help_categories', function (Blueprint $table) {
            // Add missing columns only if they don't exist
            if (!Schema::hasColumn('help_categories', 'roles')) {
                $table->json('roles')->nullable();
            }
            if (!Schema::hasColumn('help_categories', 'color')) {
                $table->string('color')->default('#007bff');
            }
        });
        
        // Handle column rename for MariaDB compatibility
        if (Schema::hasColumn('help_categories', 'order')) {
            // Add the new column first
            Schema::table('help_categories', function (Blueprint $table) {
                $table->integer('sort_order')->default(0);
            });
            
            // Copy data from old column to new column
            \Illuminate\Support\Facades\DB::statement('UPDATE help_categories SET sort_order = `order`');
            
            // Drop the old column
            Schema::table('help_categories', function (Blueprint $table) {
                $table->dropColumn('order');
            });
        } else if (!Schema::hasColumn('help_categories', 'sort_order')) {
            // Add sort_order if it doesn't exist
            Schema::table('help_categories', function (Blueprint $table) {
                $table->integer('sort_order')->default(0);
            });
        }
        
        // Add index for performance if it doesn't exist
        $indexName = 'help_categories_is_active_sort_order_index';
        $indexExists = \Illuminate\Support\Facades\DB::select("SHOW INDEX FROM help_categories WHERE Key_name = ?", [$indexName]);
        
        if (empty($indexExists)) {
            Schema::table('help_categories', function (Blueprint $table) {
                $table->index(['is_active', 'sort_order']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('help_categories', function (Blueprint $table) {
            $table->dropColumn(['roles', 'color']);
            $table->dropIndex(['is_active', 'sort_order']);
            
            // Rename back to 'order' if needed
            if (Schema::hasColumn('help_categories', 'sort_order')) {
                $table->renameColumn('sort_order', 'order');
            }
        });
    }
};
