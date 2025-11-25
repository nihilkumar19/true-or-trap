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
        $table->string('contact_person');
        $table->string('phone');
        $table->string('email');
        $table->string('social_links')->nullable();
        $table->string('website')->nullable();
        $table->string('offer_link')->nullable();
        $table->text('message')->nullable();
        $table->string('attachment')->nullable(); // file upload
        $table->string('status')->default('Pending'); // Pending / Reviewed / Approved / Rejected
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
