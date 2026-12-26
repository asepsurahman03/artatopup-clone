<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $guarded = [];

    protected $casts = [
        'input_config' => 'array',
        'popup_notice' => 'array',
        'service_badges' => 'array',
        'check_id_enabled' => 'boolean',
        'is_popular' => 'boolean',
        'is_new_release' => 'boolean',
        'is_active' => 'boolean',
        'rating_avg' => 'float',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function productGroups()
    {
        return $this->hasMany(ProductGroup::class)->orderBy('sort_order');
    }

    public function products()
    {
        return $this->hasMany(Product::class)->orderBy('sort_order');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }
}
