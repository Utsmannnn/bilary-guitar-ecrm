<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'order_id',
        'source',
        'points_change',
        'description',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'points_change' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
