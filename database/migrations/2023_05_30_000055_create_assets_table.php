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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('asset_code')->unique();
            $table->foreignId('category_id')->nullable()->constrained('asset_categories')->onDelete('set null');
            $table->enum('status', ['active', 'inactive', 'maintenance', 'disposed'])->default('active');
            $table->text('description')->nullable();
            $table->date('purchase_date');
            $table->decimal('purchase_cost', 15, 2);
            $table->decimal('current_value', 15, 2);
            $table->decimal('salvage_value', 15, 2)->default(0);
            $table->integer('useful_life_years')->nullable();
            $table->enum('depreciation_method', ['straight_line', 'reducing_balance', 'none'])->default('straight_line');
            $table->decimal('depreciation_rate', 8, 2)->nullable()->comment('Annual depreciation rate (%)');
            $table->date('last_depreciation_date')->nullable();
            $table->date('next_depreciation_date')->nullable();
            $table->foreignId('account_id')->nullable()->constrained('chart_of_accounts');
            $table->foreignId('accumulated_depreciation_account_id')->nullable()->constrained('chart_of_accounts');
            $table->foreignId('depreciation_expense_account_id')->nullable()->constrained('chart_of_accounts');
            $table->string('location')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('model')->nullable();
            $table->string('manufacturer')->nullable();
            $table->date('warranty_expiry_date')->nullable();
            $table->string('vendor')->nullable();
            $table->string('vendor_contact')->nullable();
            $table->string('insurance_policy_number')->nullable();
            $table->date('insurance_expiry_date')->nullable();
            $table->string('documents')->nullable()->comment('Comma-separated list of document paths');
            $table->string('image')->nullable()->comment('Path to the asset image');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
