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
        Schema::create('poultry_warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('warehouse_code', 50)->unique();
            $table->string('warehouse_name');
            $table->unsignedBigInteger('farm_id')->nullable();
            
            // Location
            $table->text('location')->nullable();
            $table->enum('warehouse_type', ['feed', 'medication', 'equipment', 'eggs', 'general']);
            
            // Capacity
            $table->decimal('total_capacity', 12, 2)->nullable()->comment('Capacity in cubic meters or appropriate unit');
            $table->decimal('current_utilization', 5, 2)->default(0)->comment('Percentage');
            
            // Features
            $table->boolean('temperature_controlled')->default(false);
            $table->boolean('humidity_controlled')->default(false);
            $table->enum('security_level', ['basic', 'medium', 'high'])->default('medium');
            
            // Management
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
            
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('farm_id')->references('id')->on('poultry_farms')->onDelete('set null');
            $table->foreign('manager_id')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('warehouse_type');
            $table->index('status');
        });

        // Update egg_collections to add foreign key for stored_in_warehouse_id
        Schema::table('egg_collections', function (Blueprint $table) {
            $table->foreign('stored_in_warehouse_id')
                  ->references('id')
                  ->on('poultry_warehouses')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('egg_collections', function (Blueprint $table) {
            $table->dropForeign(['stored_in_warehouse_id']);
        });
        
        Schema::dropIfExists('poultry_warehouses');
    }
};
