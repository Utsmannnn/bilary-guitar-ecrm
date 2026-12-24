<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'voucher_id',
        'order_type',
        'custom_spec',
        'shipping_address',
        'packing_kayu',
        'payment_method',
        'payment_proof',
        'subtotal',
        'discount_amount',
        'packing_fee',
        'total_amount',
        'payment_status',
        'order_status',
        'points_earned',
    ];

    protected function casts(): array
    {
        return [
            'packing_kayu' => 'boolean',
            'subtotal' => 'integer',
            'discount_amount' => 'integer',
            'packing_fee' => 'integer',
            'total_amount' => 'integer',
            'points_earned' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function testimonial(): HasOne
    {
        return $this->hasOne(Testimonial::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }
}
