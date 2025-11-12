<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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
        'trending_week' => 'boolean',
        'trending_month' => 'boolean',
        'is_enabled' => 'boolean',
        'views' => 'integer',
        'final_statement' => 'integer',
        'status' => 'integer',
    ];

    // 🔹 Relationships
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

    // 🔹 Accessor for subsequent_info (comma separated → array)
    public function getSubsequentArrayAttribute()
    {
        return $this->subsequent_info ? explode(',', $this->subsequent_info) : [];
    }

    // 🔹 Automatically create slug if not set
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($offer) {
            if (empty($offer->slug)) {
                $offer->slug = Str::slug($offer->title) . '-' . Str::random(4);
            }
        });
    }
}
