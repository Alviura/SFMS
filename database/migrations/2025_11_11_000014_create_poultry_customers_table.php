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
        Schema::create('poultry_customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code', 50)->unique();
            $table->string('customer_name');
            $table->enum('customer_type', ['wholesale', 'retail', 'contract', 'individual']);
            
            // Contact
            $table->string('contact_person')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('alternative_phone', 20)->nullable();
            
            // Address
            $table->text('physical_address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('region', 100)->nullable();
            
            // Business
            $table->string('business_registration', 100)->nullable();
            $table->string('tax_id', 100)->nullable();
            
            // Credit
            $table->decimal('credit_limit', 12, 2)->default(0);
            $table->integer('payment_terms_days')->default(0);
            $table->decimal('current_balance', 12, 2)->default(0);
            
            // Preferences
            $table->text('preferred_products')->nullable();
            $table->text('delivery_instructions')->nullable();
            
            // Status
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active');
            $table->enum('credit_status', ['good', 'watch', 'blocked'])->default('good');
            
            // Rating
            $table->integer('customer_rating')->default(5)->comment('1-5 stars');
            
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('customer_type');
            $table->index('status');
            $table->index('credit_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poultry_customers');
    }
};
