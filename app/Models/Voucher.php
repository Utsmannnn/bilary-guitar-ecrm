<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $fillable = [
        'code',
        'title',
        'discount_type',
        'discount_value',
        'min_spend',
        'target_tier',
        'valid_until',
        'usage_limit',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'min_spend' => 'integer',
            'valid_until' => 'date',
            'usage_limit' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isValidFor(User $user, int $subtotal): bool
    {
        if (!$this->is_active) {
            return false;
        }
        if ($this->valid_until && $this->valid_until->isPast()) {
            return false;
        }
        if ($subtotal < $this->min_spend) {
            return false;
        }
        if ($this->target_tier !== 'all') {
            $rank = ['acoustic' => 1, 'classic' => 2, 'maestro' => 3];
            $userRank = $rank[$user->membership_tier] ?? 1;
            $reqRank = $rank[$this->target_tier] ?? 1;
            if ($this->target_tier === 'acoustic') {
                // Voucher member baru boleh dipakai akun acoustic (atau yang belum pernah memakai voucher ini)
                if ($this->orders()->where('user_id', $user->id)->where('order_status', '!=', 'batal')->exists()) {
                    return false;
                }
            } elseif ($userRank < $reqRank) {
                return false;
            }
        }
        if ($this->usage_limit !== null) {
            $used = $this->orders()->where('order_status', '!=', 'batal')->count();
            if ($used >= $this->usage_limit) {
                return false;
            }
        }
        return true;
    }

    public function calculateDiscount(int $subtotal): int
    {
        if ($this->discount_type === 'percent') {
            return (int) floor(($subtotal * min(100, $this->discount_value)) / 100);
        }
        return min($subtotal, $this->discount_value);
    }
}
