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
    Schema::create('seller_requests', function (Blueprint $table) {
        $table->id();
        $table->string('business_name');
        $table->string('person_name');
        $table->string('phone');
        $table->string('email')->nullable();
        $table->string('social_links')->nullable();
        $table->string('website')->nullable();
        $table->string('offer_link')->nullable();
        $table->text('message')->nullable();
        $table->string('attachment')->nullable();
        $table->string('status')->default('pending'); // pending / approved / rejected
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_requests');
    }
};
