<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PointLog;
use App\Models\Testimonial;
use App\Models\User;

class LoyaltyService
{
    public const REGISTER_BONUS = 5;
    public const REVIEW_BONUS = 5;
    public const SPEND_UNIT = 50000;
    public const POINTS_PER_UNIT = 10;

    public const CLASSIC_THRESHOLD = 500;
    public const MAESTRO_THRESHOLD = 1000;

    public function __construct(private NotificationService $notifier)
    {
    }

    /**
     * Hitung poin belanja: setiap kelipatan Rp50.000 = +10 poin (dibulatkan ke bawah).
     * Dihitung dari nilai produk bersih (subtotal - discount_amount), tidak termasuk ongkir/packing.
     */
    public function calculateOrderPoints(Order $order): int
    {
        $netSpend = max(0, $order->subtotal - $order->discount_amount);
        return intdiv($netSpend, self::SPEND_UNIT) * self::POINTS_PER_UNIT;
    }

    public function awardPoints(User $user, int $points, string $source, string $description, ?int $orderId = null): void
    {
        if ($points <= 0) {
            return;
        }

        $user->increment('points_balance', $points);
        $user->refresh();

        PointLog::create([
            'user_id' => $user->id,
            'order_id' => $orderId,
            'source' => $source,
            'points_change' => $points,
            'description' => $description,
            'created_at' => now(),
        ]);

        $this->syncTier($user);
    }

    public function awardRegistrationBonus(User $user): void
    {
        $this->awardPoints(
            $user,
            self::REGISTER_BONUS,
            'registrasi',
            'Bonus pendaftaran member baru Bilary Guitar'
        );
    }

    public function awardOrderPoints(Order $order): int
    {
        if ($order->payment_status !== 'paid' || $order->order_status !== 'selesai') {
            return 0;
        }
        if ($order->points_earned > 0) {
            return 0;
        }

        $points = $this->calculateOrderPoints($order);
        if ($points <= 0) {
            return 0;
        }

        $order->update(['points_earned' => $points]);
        $this->awardPoints(
            $order->user,
            $points,
            'belanja',
            "Poin belanja lunas dari pesanan {$order->order_code}",
            $order->id
        );

        return $points;
    }

    public function awardTestimonialBonus(Testimonial $testimonial): void
    {
        if ($testimonial->point_awarded || $testimonial->moderation_status !== 'approved') {
            return;
        }

        $testimonial->update(['point_awarded' => true]);
        $this->awardPoints(
            $testimonial->user,
            self::REVIEW_BONUS,
            'ulasan',
            "Bonus ulasan disetujui untuk pesanan #{$testimonial->order_id}",
            $testimonial->order_id
        );
    }

    /**
     * Sinkronisasi tier: Acoustic (<500), Classic (500-999), Maestro (>=1000).
     */
    public function syncTier(User $user): bool
    {
        $oldTier = $user->membership_tier;
        $points = (int) $user->points_balance;

        $newTier = 'acoustic';
        if ($points >= self::MAESTRO_THRESHOLD) {
            $newTier = 'maestro';
        } elseif ($points >= self::CLASSIC_THRESHOLD) {
            $newTier = 'classic';
        }

        if ($newTier !== $oldTier) {
            $user->update(['membership_tier' => $newTier]);
            $label = $user->tierLabel();
            $benefitText = implode("\n- ", $user->tierBenefits());

            $this->notifier->send(
                $user->email,
                "Selamat! Membership Tier Anda Naik ke {$label}",
                "Halo {$user->name},\n\nTotal saldo poin Anda kini {$points} poin sehingga status Anda naik ke tier {$label}.\n\nBenefit aktif:\n- {$benefitText}\n\nTerima kasih telah setia bersama Bilary Guitar!",
                'tier_up',
                $user
            );
            return true;
        }

        return false;
    }
}
