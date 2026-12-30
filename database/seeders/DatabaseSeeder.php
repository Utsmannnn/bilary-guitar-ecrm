<?php

namespace Database\Seeders;

use App\Models\PointLog;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@bilaryguitar.test'],
            [
                'name' => 'Owner Bilary Guitar',
                'phone_wa' => '081200000001',
                'password' => Hash::make('password123'),
                'role' => 'owner',
                'membership_tier' => 'maestro',
                'points_balance' => 0,
                'referral_code' => 'OWNERBG',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@bilaryguitar.test'],
            [
                'name' => 'Admin Bilary Guitar',
                'phone_wa' => '081200000002',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'membership_tier' => 'acoustic',
                'points_balance' => 0,
                'referral_code' => 'ADMINBG',
            ]
        );

        $demoCustomer = User::updateOrCreate(
            ['email' => 'pelanggan@bilaryguitar.test'],
            [
                'name' => 'Pelanggan Demo',
                'phone_wa' => '081200000003',
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
                'membership_tier' => 'acoustic',
                'points_balance' => 5,
                'referral_code' => 'PELANGGAN1',
            ]
        );

        if (! $demoCustomer->pointLogs()->where('source', 'registrasi')->exists()) {
            PointLog::create([
                'user_id' => $demoCustomer->id,
                'source' => 'registrasi',
                'points_change' => 5,
                'description' => 'Bonus pendaftaran member baru (akun demo)',
                'created_at' => now(),
            ]);
        }

        Voucher::updateOrCreate(
            ['code' => 'NEWMEMBER20'],
            [
                'title' => 'Voucher Member Baru 20%',
                'discount_type' => 'percent',
                'discount_value' => 20,
                'min_spend' => 0,
                'target_tier' => 'acoustic',
                'valid_until' => null,
                'is_active' => true,
            ]
        );

        Voucher::updateOrCreate(
            ['code' => 'CLASSIC25K'],
            [
                'title' => 'Benefit Tier Classic — Potongan Rp25.000',
                'discount_type' => 'fixed',
                'discount_value' => 25000,
                'min_spend' => 0,
                'target_tier' => 'classic',
                'valid_until' => null,
                'is_active' => true,
            ]
        );

        $this->call(ProductCatalogSeeder::class);
    }
}
