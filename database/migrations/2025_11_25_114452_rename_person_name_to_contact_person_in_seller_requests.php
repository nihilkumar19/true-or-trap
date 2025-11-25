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
    DB::statement("ALTER TABLE seller_requests CHANGE `person_name` `contact_person` VARCHAR(255) NULL");
}

public function down()
{
    DB::statement("ALTER TABLE seller_requests CHANGE `contact_person` `person_name` VARCHAR(255) NULL");
}
};
