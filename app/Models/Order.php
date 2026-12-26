<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = [
        'paid_at' => 'datetime',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getMaskedInvoiceAttribute(): string
    {
        $inv = $this->invoice_number;
        if (strlen($inv) <= 10) {
            return substr($inv, 0, 5) . '*****' . substr($inv, -3);
        }
        return substr($inv, 0, 5) . '*****' . substr($inv, -8);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'paid' => 'Dibayar',
            'processing' => 'Diproses',
            'success' => 'Sukses',
            'cancelled' => 'Batal',
            'refund' => 'Refund',
            default => 'Tertunda',
        };
    }
}
