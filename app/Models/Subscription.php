<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',       // 🔥 added for paid plans
        'plan_name',     // used for Elite manual plan
        'duration',
        'reason',        // optional
        'status',
        'starts_at',     // 🔥 added
        'ends_at',       // 🔥 added
        'valid_till',    // 🔥 added
        'requested_on',
        'approved_on',
    ];

    protected $casts = [
        'starts_at'    => 'datetime',
        'ends_at'      => 'datetime',
        'valid_till'   => 'date',
        'requested_on' => 'datetime',
        'approved_on'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔥 Relationship to paid subscription plan
    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }
}
