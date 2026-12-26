<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $guarded = [];

    protected $casts = [
        'fee_percent' => 'float',
        'fee_flat' => 'integer',
        'min_amount' => 'integer',
        'is_maintenance' => 'boolean',
        'requires_login' => 'boolean',
    ];

    public function calculateFee(int $baseAmount): int
    {
        $percentFee = (int) round($baseAmount * ($this->fee_percent / 100));
        return $percentFee + $this->fee_flat;
    }
}
