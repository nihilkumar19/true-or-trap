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
    Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('plan_name')->default('Elite Access');
        $table->string('duration')->default('1 Month');   // simple text for now
        $table->string('status')->default('Pending');     // Pending / Approved / Rejected
        $table->timestamp('requested_on')->nullable();
        $table->timestamp('approved_on')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('subscriptions');
}

};
