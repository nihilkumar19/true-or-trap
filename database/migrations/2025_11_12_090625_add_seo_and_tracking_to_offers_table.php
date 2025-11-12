

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('article_offers', function (Blueprint $table) {
            // only add columns that don't already exist
            if (!Schema::hasColumn('article_offers', 'views')) {
                $table->unsignedBigInteger('views')->default(0)->after('status');
            }
            if (!Schema::hasColumn('article_offers', 'seo_title')) {
                $table->string('seo_title')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('article_offers', 'seo_description')) {
                $table->text('seo_description')->nullable()->after('seo_title');
            }
        });
    }

    public function down(): void {
        Schema::table('article_offers', function (Blueprint $table) {
            $table->dropColumn(['views', 'seo_title', 'seo_description']);
        });
    }
};
