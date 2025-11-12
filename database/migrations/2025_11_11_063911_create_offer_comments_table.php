<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_comments', function (Blueprint $table) {
            $table->id();

            // Link to offer (article_offers.id)
            $table->foreignId('offer_id')
                  ->constrained('article_offers')
                  ->onDelete('cascade');

            // Optional link to registered user (if logged-in)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Snapshot fields (so we see details even if user record changes)
            $table->string('user_name')->nullable();
            $table->string('user_email')->nullable();
            $table->string('user_phone', 20)->nullable();

            $table->text('comment_text');

            // Admin flags
            $table->boolean('is_reviewed')->default(false);

            $table->timestamps();

            $table->index(['offer_id', 'is_reviewed']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_comments');
    }
};
