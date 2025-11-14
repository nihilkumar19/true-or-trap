<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Setting Model
class Setting extends Model
{
    protected $fillable = ['key', 'value'];
// Setting Model - Get a setting value by key
    public static function getValue($key, $default = null)
    {
        return optional(static::where('key', $key)->first())->value ?? $default;
    }
// Set or update a setting value by key
    public static function setValue($key, $value)
    {
        return static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
