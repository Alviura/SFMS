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
        Schema::create('financial_statements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', [
                'balance_sheet',
                'income_statement',
                'cash_flow_statement',
                'trial_balance',
                'general_ledger',
                'accounts_receivable',
                'accounts_payable',
                'custom'
            ]);
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['draft', 'generated', 'approved', 'published'])->default('draft');
            $table->text('description')->nullable();
            $table->json('parameters')->nullable()->comment('JSON parameters used to generate the statement');
            $table->json('data')->nullable()->comment('JSON data of the generated statement');
            $table->string('file_path')->nullable()->comment('Path to the generated PDF/Excel file');
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_statements');
    }
};
