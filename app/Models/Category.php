<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function games()
    {
        return $this->hasMany(Game::class)->where('is_active', true)->orderBy('sort_order');
    }
}
