<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $table = 'subcategories';

    protected $fillable = [
        'category_id',
        'name',
        'icon',
        'display_order',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
