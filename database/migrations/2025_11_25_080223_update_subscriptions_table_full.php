<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {

            // For paid plans
            if (!Schema::hasColumn('subscriptions', 'plan_id')) {
                $table->unsignedBigInteger('plan_id')->nullable()->after('user_id');
            }

            // Manual Elite Request
            if (!Schema::hasColumn('subscriptions', 'plan_name')) {
                $table->string('plan_name')->nullable()->after('plan_id');
            }

            if (!Schema::hasColumn('subscriptions', 'duration')) {
                $table->string('duration')->nullable()->after('plan_name');
            }

            if (!Schema::hasColumn('subscriptions', 'reason')) {
                $table->text('reason')->nullable()->after('duration');
            }

            // Paid plan dates
            if (!Schema::hasColumn('subscriptions', 'starts_at')) {
                $table->dateTime('starts_at')->nullable()->after('reason');
            }

            if (!Schema::hasColumn('subscriptions', 'ends_at')) {
                $table->dateTime('ends_at')->nullable()->after('starts_at');
            }

            if (!Schema::hasColumn('subscriptions', 'valid_till')) {
                $table->date('valid_till')->nullable()->after('ends_at');
            }

            // Request system
            if (!Schema::hasColumn('subscriptions', 'requested_on')) {
                $table->dateTime('requested_on')->nullable()->after('valid_till');
            }

            if (!Schema::hasColumn('subscriptions', 'approved_on')) {
                $table->dateTime('approved_on')->nullable()->after('requested_on');
            }
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn([
                'plan_id',
                'plan_name',
                'duration',
                'reason',
                'starts_at',
                'ends_at',
                'valid_till',
                'requested_on',
                'approved_on',
            ]);
        });
    }
};
