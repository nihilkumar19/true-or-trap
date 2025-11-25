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
    Schema::create('reports', function (Blueprint $table) {
        $table->id();
        $table->string('offer_link');
        $table->string('platform');
        $table->text('description')->nullable();
        $table->string('user_name')->nullable();
        $table->string('contact')->nullable();
        $table->string('opinion');
        $table->string('screenshot')->nullable();
        $table->string('status')->default('Pending');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
