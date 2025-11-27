<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('reports', function (Blueprint $table) {
        if (Schema::hasColumn('reports', 'contact')) {
            $table->dropColumn('contact');
        }
    });
}

public function down()
{
    Schema::table('reports', function (Blueprint $table) {
        $table->string('contact')->nullable();
    });
}

};
