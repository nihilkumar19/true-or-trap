<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferComment extends Model
{
    protected $table = 'offer_comments';

    protected $fillable = [
        'offer_id',
        'user_id',
        'user_name',
        'user_email',
        'user_phone',
        'comment_text',
        'is_reviewed',
    ];

    protected $casts = [
        'is_reviewed' => 'boolean',
    ];

    public function offer()
    {
        return $this->belongsTo(\App\Models\ArticleOffer::class, 'offer_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
