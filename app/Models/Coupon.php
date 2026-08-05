<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_amount',
        'min_order_amount',
        'valid_until',
        'status',
    ];

    protected $casts = [
        'valid_until' => 'date',
        'status' => 'boolean',
    ];

    /**
     * Check if coupon is valid for a given subtotal.
     */
    public function isValidFor($subtotal): bool
    {
        if (!$this->status) {
            return false;
        }

        if ($this->valid_until && $this->valid_until->isPast()) {
            return false;
        }

        if ($subtotal < $this->min_order_amount) {
            return false;
        }

        return true;
    }

    /**
     * Calculate discount for a given subtotal.
     */
    public function calculateDiscount($subtotal): float
    {
        if ($this->discount_type === 'percent') {
            return round(($subtotal * $this->discount_amount) / 100, 2);
        }

        return min((float)$this->discount_amount, (float)$subtotal);
    }
}
