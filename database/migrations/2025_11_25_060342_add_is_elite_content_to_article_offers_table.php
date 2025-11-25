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
    Schema::table('article_offers', function (Blueprint $table) {
        $table->boolean('is_elite_content')->default(false)->after('final_statement');
    });
}

public function down(): void
{
    Schema::table('article_offers', function (Blueprint $table) {
        $table->dropColumn('is_elite_content');
    });
}

};
