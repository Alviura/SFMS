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
        $table->decimal('hours_worked', 8, 2)->default(0)->after('payment_date');
    });
}

public function down(): void
{
    Schema::table('employee_payrolls', function (Blueprint $table) {
        $table->dropColumn('hours_worked');
    });
}

};
