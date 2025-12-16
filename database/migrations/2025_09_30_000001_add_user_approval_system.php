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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('is_active');
            $table->boolean('is_main_admin')->default(false)->after('approval_status');
            $table->unsignedBigInteger('approved_by')->nullable()->after('is_main_admin');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('rejection_reason')->nullable()->after('approved_at');
            
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['approval_status', 'is_active']);
            $table->index('is_main_admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropIndex(['approval_status', 'is_active']);
            $table->dropIndex(['is_main_admin']);
            $table->dropColumn([
                'approval_status', 
                'is_main_admin', 
                'approved_by', 
                'approved_at', 
                'rejection_reason'
            ]);
        });
    }
};
