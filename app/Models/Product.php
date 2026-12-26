<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_flash_sale' => 'boolean',
        'is_active' => 'boolean',
        'price_member' => 'integer',
        'price_silver' => 'integer',
        'price_gold' => 'integer',
        'price_pro' => 'integer',
        'original_price' => 'integer',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function group()
    {
        return $this->belongsTo(ProductGroup::class, 'product_group_id');
    }

    public function priceForTier(?string $tier = 'member'): int
    {
        return match ($tier) {
            'pro', 'admin' => $this->price_pro,
            'gold' => $this->price_gold,
            'silver' => $this->price_silver,
            default => $this->price_member,
        };
    }
}
