<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code','type','value','active','expires_at','usage_limit','used_count'];
    protected $casts = ['active'=>'boolean','expires_at'=>'datetime'];

    public function isValid(): bool
    {
        if (!$this->active) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        if (!is_null($this->usage_limit) && $this->used_count >= $this->usage_limit) return false;
        return true;
    }

    public function discountAmount(float $subtotal): float
    {
        if ($this->type === 'percent') {
            return round(($subtotal * ((float)$this->value)) / 100, 2);
        }
        return min($subtotal, (float)$this->value);
    }
}
