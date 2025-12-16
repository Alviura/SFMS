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
        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('account_code')->unique();
            $table->string('name');
            $table->enum('type', [
                'asset',
                'liability',
                'equity',
                'income',
                'expense'
            ]);
            $table->enum('sub_type', [
                // Asset sub-types
                'current_asset',
                'fixed_asset',
                'inventory',
                'bank',
                'cash',
                'receivable',
                'other_asset',
                // Liability sub-types
                'current_liability',
                'long_term_liability',
                'payable',
                'credit_card',
                'other_liability',
                // Equity sub-types
                'capital',
                'drawing',
                'retained_earnings',
                'other_equity',
                // Income sub-types
                'milk_sales',
                'livestock_sales',
                'crop_sales',
                'other_income',
                // Expense sub-types
                'feed',
                'veterinary',
                'labor',
                'utilities',
                'fuel',
                'maintenance',
                'insurance',
                'depreciation',
                'interest',
                'tax',
                'other_expense'
            ]);
            $table->foreignId('parent_id')->nullable()->constrained('chart_of_accounts')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_system')->default(false)->comment('System accounts cannot be deleted');
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->decimal('current_balance', 15, 2)->default(0);
            $table->boolean('is_bank_reconciliation')->default(false)->comment('Whether this account requires bank reconciliation');
            $table->string('bank_account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('bank_account_type')->nullable();
            $table->string('tax_code')->nullable();
            $table->decimal('tax_rate', 5, 2)->nullable();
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
        Schema::dropIfExists('chart_of_accounts');
    }
};
