<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone_wa',
        'password',
        'role',
        'membership_tier',
        'points_balance',
        'referral_code',
        'referred_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'points_balance' => 'integer',
        ];
    }

    public function isAdminOrOwner(): bool
    {
        return in_array($this->role, ['admin', 'owner'], true);
    }

    public function tierLabel(): string
    {
        return match ($this->membership_tier) {
            'maestro' => 'Maestro',
            'classic' => 'Classic',
            default => 'Acoustic',
        };
    }

    public function tierBenefits(): array
    {
        return match ($this->membership_tier) {
            'maestro' => [
                'Gratis setting/setup gitar setiap pembelian',
                'Voucher potongan belanja Rp25.000 (kode: CLASSIC25K)',
                'Gratis 1 gigbag (tas gitar Bilary)',
            ],
            'classic' => [
                'Gratis setting/setup gitar setiap pembelian',
                'Voucher potongan belanja Rp25.000 (kode: CLASSIC25K)',
            ],
            default => [
                'Gratis setting/setup gitar setiap pembelian',
            ],
        };
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function pointLogs(): HasMany
    {
        return $this->hasMany(PointLog::class)->orderByDesc('created_at');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }
}
