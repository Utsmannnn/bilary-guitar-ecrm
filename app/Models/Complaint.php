<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    protected $fillable = [
        'ticket_code',
        'user_id',
        'order_id',
        'category',
        'title',
        'message',
        'photo_proof',
        'status',
        'admin_response',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public static function categories(): array
    {
        return [
            'kerusakan_pengiriman' => 'Kerusakan Pengiriman',
            'kualitas_setup' => 'Kualitas / Setup Gitar',
            'salah_kurang' => 'Pesanan Salah / Kurang',
            'garansi' => 'Klaim Garansi',
        ];
    }

    public function categoryLabel(): string
    {
        return self::categories()[$this->category] ?? $this->category;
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
