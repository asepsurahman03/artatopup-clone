<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_public' => 'boolean',
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function calculateDiscount(int $amount): int
    {
        if (!$this->is_active || $amount < $this->min_purchase) {
            return 0;
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return 0;
        }
        if ($this->used_count >= $this->quota) {
            return 0;
        }

        if ($this->discount_type === 'percent') {
            $disc = (int) round($amount * ($this->discount_value / 100));
            if ($this->max_discount) {
                $disc = min($disc, $this->max_discount);
            }
            return min($disc, $amount);
        }

        return min((int) $this->discount_value, $amount);
    }
}
