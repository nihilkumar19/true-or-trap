<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_offers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');

            $table->string('title');
            $table->string('slug')->unique();

            $table->string('social_link')->nullable();
            $table->string('thumbnail')->nullable();

            $table->longText('description')->nullable();

            // final statement as tinyInt: 1=true,2=false,3=under verification
            $table->unsignedTinyInteger('final_statement')->default(3);

            // flags (integers/booleans)
            $table->boolean('trending_week')->default(false);
            $table->boolean('trending_month')->default(false);
            $table->boolean('is_enabled')->default(true);

            // subsequent info stored as comma-separated string (e.g. "Price Mismatch,Stock Not Available")
            $table->string('subsequent_info')->nullable();

            // status: 0=draft,1=published,2=unpublished
            $table->tinyInteger('status')->default(0);

            $table->unsignedInteger('views_count')->default(0);

            $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();

            $table->unsignedTinyInteger('display_order')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('article_offers');
    }
};
 