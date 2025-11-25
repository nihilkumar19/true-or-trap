<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerRequest extends Model
{
    protected $fillable = [
        'business_name',
        'contact_person',
        'phone',
        'email',
        'social_links',
        'website',
        'offer_link',
        'message',
        'attachment',
        'status',
    ];
}