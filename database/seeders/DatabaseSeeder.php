<?php

namespace Database\Seeders;

use App\Models\PointLog;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Demo (Owner, Admin, Pelanggan)
        // PENTING: Ganti kata sandi sebelum digunakan pada lingkungan produksi / publik.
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

        if (!$demoCustomer->pointLogs()->where('source', 'registrasi')->exists()) {
            PointLog::create([
                'user_id' => $demoCustomer->id,
                'source' => 'registrasi',
                'points_change' => 5,
                'description' => 'Bonus pendaftaran member baru (akun demo)',
                'created_at' => now(),
            ]);
        }

        // 2. Lima Seri Gitar Terkonfirmasi Bilary Guitar
        // Catatan: `series_line`, `stock_qty`, `soundcheck_url`, dan `artisan_source` adalah nilai awal
        // untuk mempermudah demo — silakan sesuaikan dengan data resmi toko.
        $guitars = [
            [
                'name' => 'Bilary Laras',
                'type' => 'gitar',
                'series_line' => 'classic',
                'wood_spec' => 'Ukuran 3/4 (sesuaikan spesifikasi kayu)',
                'price' => 400000,
                'stock_qty' => 10,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => 'Gitar Cak Bi',
                'description' => 'Gitar seri 3/4 berukuran ringkas, nyaman untuk pemula, pelajar, dan latihan harian.',
            ],
            [
                'name' => 'Bilary Sekar',
                'type' => 'gitar',
                'series_line' => 'classic',
                'wood_spec' => 'Gitar klasik senar nilon (sesuaikan spesifikasi kayu)',
                'price' => 500000,
                'stock_qty' => 8,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => 'Gitar Mesem Muharrom',
                'description' => 'Gitar klasik bernuansa lembut dengan senar nilon yang ramah bagi jari pemula.',
            ],
            [
                'name' => 'Bilary Alun',
                'type' => 'gitar',
                'series_line' => 'classic',
                'wood_spec' => 'Akustik menengah (sesuaikan spesifikasi kayu)',
                'price' => 515000,
                'stock_qty' => 2,
                'stock_status' => 'menipis',
                'soundcheck_url' => null,
                'artisan_source' => 'Gitar Dul',
                'description' => 'Gitar akustik kelas menengah untuk belajar intensif dan bermain bersama.',
            ],
            [
                'name' => 'Bilary Gema',
                'type' => 'gitar',
                'series_line' => 'premium',
                'wood_spec' => 'Bahan sapele',
                'price' => 600000,
                'stock_qty' => 6,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => 'Gitar Cak Bi',
                'description' => 'Gitar akustik berbahan kayu sapele dengan proyeksi hangat untuk hobi maupun panggung.',
            ],
            [
                'name' => 'Bilary Wening',
                'type' => 'gitar',
                'series_line' => 'premium',
                'wood_spec' => 'Bahan cypress',
                'price' => 670000,
                'stock_qty' => 0,
                'stock_status' => 'po',
                'soundcheck_url' => null,
                'artisan_source' => 'Gitar Mesem Muharrom',
                'description' => 'Gitar akustik berbahan kayu cypress berkarakter jernih, cocok untuk kebutuhan tampil dan rekaman.',
            ],
        ];

        foreach ($guitars as $item) {
            Product::updateOrCreate(['name' => $item['name']], $item);
        }

        // 3. Aksesori & Jasa (HARGA SIMULASI AWAL — WAJIB DIGANTI HARGA RESMI TOKO!)
        $extras = [
            ['name' => 'Tas Gitar / Gigbag Bilary', 'type' => 'aksesoris', 'price' => 75000, 'stock_qty' => 15, 'is_bundle_item' => true, 'description' => '[Harga awal simulasi — sesuaikan] Tas gitar untuk seluruh seri Bilary Guitar.'],
            ['name' => 'Capo Gitar', 'type' => 'aksesoris', 'price' => 35000, 'stock_qty' => 20, 'is_bundle_item' => false, 'description' => '[Harga awal simulasi — sesuaikan] Capo akustik/klasik.'],
            ['name' => 'Kunci L Truss Rod', 'type' => 'aksesoris', 'price' => 15000, 'stock_qty' => 25, 'is_bundle_item' => false, 'description' => '[Harga awal simulasi — sesuaikan] Kunci L untuk penyetelan leher gitar.'],
            ['name' => 'Pick Gitar', 'type' => 'aksesoris', 'price' => 5000, 'stock_qty' => 50, 'is_bundle_item' => false, 'description' => '[Harga awal simulasi — sesuaikan] Pick gitar akustik.'],
            ['name' => 'Senar String (Steel)', 'type' => 'aksesoris', 'price' => 45000, 'stock_qty' => 20, 'is_bundle_item' => true, 'description' => '[Harga awal simulasi — sesuaikan] Satu set senar akustik steel.'],
            ['name' => 'Senar Nilon', 'type' => 'aksesoris', 'price' => 45000, 'stock_qty' => 20, 'is_bundle_item' => true, 'description' => '[Harga awal simulasi — sesuaikan] Satu set senar gitar klasik nilon.'],
            ['name' => 'Upgrade Pickup Preamp', 'type' => 'jasa', 'price' => 180000, 'stock_qty' => 10, 'is_bundle_item' => false, 'description' => '[Harga awal simulasi — sesuaikan] Opsi up-selling penambahan pickup preamp siap panggung.'],
            ['name' => 'Jasa Setting / Setup Gitar', 'type' => 'jasa', 'price' => 50000, 'stock_qty' => 99, 'is_bundle_item' => false, 'description' => '[Harga awal simulasi — gratis untuk seluruh member tier Acoustic, Classic, & Maestro saat pembelian gitar].'],
            ['name' => 'Jasa Servis Gitar Workshop', 'type' => 'jasa', 'price' => 75000, 'stock_qty' => 99, 'is_bundle_item' => false, 'description' => '[Harga awal simulasi — sesuaikan] Servis dan perawatan gitar langsung di workshop Kec. Baki, Sukoharjo.'],
        ];

        foreach ($extras as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                array_merge(['stock_status' => 'ready_stock', 'series_line' => null], $item)
            );
        }

        // 4. Voucher Promo Awal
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
    }
}
