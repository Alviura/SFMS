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
        Schema::create('help_article_feedback', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('help_article_id');
            $table->unsignedBigInteger('user_id');
            $table->boolean('is_helpful'); // true for helpful, false for not helpful
            $table->text('comment')->nullable();
            $table->integer('rating')->nullable(); // 1-5 star rating
            $table->timestamps();
            
            $table->foreign('help_article_id')->references('id')->on('help_articles')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->unique(['help_article_id', 'user_id']); // One feedback per user per article
            $table->index(['help_article_id', 'is_helpful']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('help_article_feedback');
    }
};
