<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    // Banner Model
    protected $fillable = [
        'image',
        'link',
        'order_no',
    ];
}
