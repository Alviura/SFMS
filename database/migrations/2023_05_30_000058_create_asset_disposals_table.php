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
        Schema::create('asset_disposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->date('disposal_date');
            $table->enum('disposal_type', ['sale', 'scrapped', 'donated', 'stolen', 'lost', 'other']);
            $table->decimal('disposal_amount', 15, 2)->default(0);
            $table->decimal('book_value_at_disposal', 15, 2);
            $table->decimal('gain_loss', 15, 2);
            $table->foreignId('journal_id')->nullable()->constrained('journals');
            $table->string('buyer_name')->nullable();
            $table->string('buyer_contact')->nullable();
            $table->text('documents')->nullable()->comment('Comma-separated list of document paths');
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
        Schema::dropIfExists('asset_disposals');
    }
};
