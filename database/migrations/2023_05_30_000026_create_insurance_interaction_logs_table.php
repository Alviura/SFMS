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
        Schema::create('insurance_interaction_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('insurance_providers')->onDelete('cascade');
            $table->foreignId('policy_id')->nullable()->constrained('insurance_policies')->onDelete('set null');
            $table->foreignId('claim_id')->nullable()->constrained('insurance_claims')->onDelete('set null');
            $table->foreignId('user_id')->constrained()->comment('User who logged the interaction');
            $table->enum('interaction_type', ['call', 'email', 'meeting', 'letter', 'other'])->default('other');
            $table->string('contact_person')->nullable();
            $table->text('description');
            $table->date('interaction_date');
            $table->time('interaction_time');
            $table->enum('outcome', ['positive', 'negative', 'neutral', 'pending'])->default('neutral');
            $table->string('document_path')->nullable()->comment('Path to uploaded document');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insurance_interaction_logs');
    }
};
