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
        Schema::table('employee_payrolls', function (Blueprint $table) {
            // Add detailed deduction columns (only the ones that don't exist)
            $table->decimal('tax_deductions', 10, 2)->default(0)->after('tax')->comment('PAYE Tax deductions');
            $table->decimal('nhif_deductions', 10, 2)->default(0)->after('tax_deductions')->comment('NHIF deductions');
            $table->decimal('nssf_deductions', 10, 2)->default(0)->after('nhif_deductions')->comment('NSSF deductions');
            $table->decimal('loan_deductions', 10, 2)->default(0)->after('nssf_deductions')->comment('Loan deductions');
            $table->decimal('other_deductions', 10, 2)->default(0)->after('loan_deductions')->comment('Other deductions');
            
            // Add bonuses field (different from bonus)
            $table->decimal('bonuses', 10, 2)->default(0)->after('bonus')->comment('Additional bonuses');
            
            // Add tax_amount as an alias for tax (we'll keep both for compatibility)
            $table->decimal('tax_amount', 10, 2)->default(0)->after('tax')->comment('Total tax amount (alias for tax)');
            
            // Note: hours_worked already exists, so we skip it
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_payrolls', function (Blueprint $table) {
            // Remove only the new columns we added
            $table->dropColumn([
                'tax_deductions',
                'nhif_deductions', 
                'nssf_deductions',
                'loan_deductions',
                'other_deductions',
                'bonuses',
                'tax_amount'
                // Note: keeping hours_worked as it existed before
            ]);
        });
    }
};
