<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Article Offer Model
class ArticleOffer extends Model
{
    protected $table = 'article_offers';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'seo_title',
        'seo_description',
        'social_link',
        'thumbnail',
        'description',
        'final_statement',
        'is_elite_content', // 👈 NEW
        'trending_week',
        'trending_month',
        'is_enabled',
        'subsequent_info',
        'status',
        'views',
        'created_by',
        'display_order',
    ];

    protected $casts = [
        'is_elite_content' => 'boolean',
        'trending_week' => 'boolean',
        'trending_month' => 'boolean',
        'is_enabled' => 'boolean',
        'views' => 'integer',
        'final_statement' => 'integer',
        'status' => 'integer',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function comments()
    {
        return $this->hasMany(OfferComment::class, 'offer_id');
    }

    // Convert "a,b,c" → ["a","b","c"]
    public function getSubsequentArrayAttribute()
    {
        return $this->subsequent_info ? explode(',', $this->subsequent_info) : [];
    }
}
