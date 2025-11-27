<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Category Model
class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'display_order',
    ];

     /** Relation: Category → Offers */
    public function offers()
    {
        return $this->hasMany(\App\Models\ArticleOffer::class, 'category_id');
    }
}
