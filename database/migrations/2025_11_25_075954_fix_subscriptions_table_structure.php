<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('subscriptions', function (Blueprint $table) {

            // For paid plans
            if (!Schema::hasColumn('subscriptions', 'plan_id')) {
                $table->unsignedBigInteger('plan_id')->nullable()->after('user_id');
            }

            if (!Schema::hasColumn('subscriptions', 'starts_at')) {
                $table->timestamp('starts_at')->nullable()->after('status');
            }

            if (!Schema::hasColumn('subscriptions', 'ends_at')) {
                $table->timestamp('ends_at')->nullable()->after('starts_at');
            }

            if (!Schema::hasColumn('subscriptions', 'valid_till')) {
                $table->date('valid_till')->nullable()->after('ends_at');
            }

            // For Elite manual request system
            if (!Schema::hasColumn('subscriptions', 'plan_name')) {
                $table->string('plan_name')->nullable()->after('plan_id');
            }

            if (!Schema::hasColumn('subscriptions', 'duration')) {
                $table->string('duration')->nullable()->after('plan_name');
            }

            if (!Schema::hasColumn('subscriptions', 'reason')) {
                $table->text('reason')->nullable()->after('duration');
            }
        });
    }

    public function down()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn([
                'plan_id',
                'starts_at',
                'ends_at',
                'valid_till',
                'plan_name',
                'duration',
                'reason',
            ]);
        });
    }
};
