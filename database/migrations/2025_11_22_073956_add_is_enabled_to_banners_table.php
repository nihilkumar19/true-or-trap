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
    Schema::table('banners', function (Blueprint $table) {
        $table->boolean('is_enabled')->default(1)->after('order_no');
    });
}

public function down(): void
{
    Schema::table('banners', function (Blueprint $table) {
        $table->dropColumn('is_enabled');
    });
}

};
