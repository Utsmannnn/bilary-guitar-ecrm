<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'type',
        'series_line',
        'wood_spec',
        'price',
        'stock_qty',
        'stock_status',
        'soundcheck_url',
        'artisan_source',
        'photo_url',
        'is_bundle_item',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock_qty' => 'integer',
            'is_bundle_item' => 'boolean',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockLabel(): string
    {
        return match ($this->stock_status) {
            'menipis' => 'Stok Menipis',
            'po' => 'Pre-Order (PO)',
            default => 'Ready Stock',
        };
    }

    public function isSafeSoundcheckUrl(): bool
    {
        if (!$this->soundcheck_url) {
            return false;
        }
        $scheme = parse_url($this->soundcheck_url, PHP_URL_SCHEME);
        return in_array(strtolower((string) $scheme), ['http', 'https'], true);
    }
}
