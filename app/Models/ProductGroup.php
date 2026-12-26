<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductGroup extends Model
{
    protected $guarded = [];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class)->where('is_active', true)->orderBy('sort_order');
    }
}
