<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // Plan name
            $table->text('description')->nullable(); // Plan description
            $table->decimal('price', 8, 2)->default(0); // e.g. 199.00
            $table->integer('duration_days')->default(30); // validity in days
            $table->boolean('is_active')->default(true);   // active/inactive
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
