<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
    'offer_link',
    'platform',
    'description',
    'user_name',
    'contact',
    'user_opinion',   // ← missing earlier
    'screenshot',
    'status',
];

}
