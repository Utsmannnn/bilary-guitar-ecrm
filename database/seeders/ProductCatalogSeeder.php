<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductCatalogSeeder extends Seeder
{
    /**
     * Populate the storefront catalog from the user's phpMyAdmin export.
     */
    public function run(): void
    {
        $illustrationNote = '[Ilustrasi katalog — bukan foto resmi] ';
        $catalogImages = [
            'Bilary Laras' => '/images/bilary-laras.svg',
            'Bilary Sekar' => '/images/bilary-sekar.svg',
            'Bilary Alun' => '/images/bilary-alun.svg',
            'Bilary Gema' => '/images/bilary-gema.svg',
            'Bilary Wening' => '/images/bilary-wening.svg',
            'Tas Gitar / Gigbag Bilary' => '/images/bilary-gigbag.svg',
            'Capo Gitar' => '/images/bilary-capo.svg',
            'Kunci L Truss Rod' => '/images/bilary-truss-rod-key.svg',
            'Pick Gitar' => '/images/bilary-pick.svg',
            'Senar String (Steel)' => '/images/bilary-steel-strings.svg',
            'Senar Nilon' => '/images/bilary-nylon-strings.svg',
            'Upgrade Pickup Preamp' => '/images/bilary-preamp.svg',
            'Jasa Setting / Setup Gitar' => '/images/bilary-setup-service.svg',
            'Jasa Servis Gitar Workshop' => '/images/bilary-workshop-service.svg',
        ];

        $products = [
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
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => $illustrationNote.'Gitar seri 3/4 berukuran ringkas, nyaman untuk pemula, pelajar, dan latihan harian.',
            ],
            [
                'name' => 'Bilary Sekar',
                'type' => 'gitar',
                'series_line' => 'classic',
                'wood_spec' => 'Gitar klasik senar nilon (sesuaikan spesifikasi kayu)',
                'price' => 500000,
                'stock_qty' => 7,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => 'Gitar Mesem Muharrom',
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => $illustrationNote.'Gitar klasik bernuansa lembut dengan senar nilon yang ramah bagi jari pemula.',
            ],
            [
                'name' => 'Bilary Alun',
                'type' => 'gitar',
                'series_line' => 'classic',
                'wood_spec' => 'Akustik menengah (sesuaikan spesifikasi kayu)',
                'price' => 515000,
                'stock_qty' => 1,
                'stock_status' => 'menipis',
                'soundcheck_url' => null,
                'artisan_source' => 'Gitar Dul',
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => $illustrationNote.'Gitar akustik kelas menengah untuk belajar intensif dan bermain bersama.',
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
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => $illustrationNote.'Gitar akustik berbahan kayu sapele dengan proyeksi hangat untuk hobi maupun panggung.',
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
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => $illustrationNote.'Gitar akustik berbahan kayu cypress berkarakter jernih, cocok untuk kebutuhan tampil dan rekaman.',
            ],
            [
                'name' => 'Tas Gitar / Gigbag Bilary',
                'type' => 'aksesoris',
                'series_line' => null,
                'wood_spec' => null,
                'price' => 75000,
                'stock_qty' => 14,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => null,
                'photo_url' => null,
                'is_bundle_item' => true,
                'description' => '[Harga awal simulasi — sesuaikan] Tas gitar untuk seluruh seri Bilary Guitar.',
            ],
            [
                'name' => 'Capo Gitar',
                'type' => 'aksesoris',
                'series_line' => null,
                'wood_spec' => null,
                'price' => 35000,
                'stock_qty' => 20,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => null,
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => '[Harga awal simulasi — sesuaikan] Capo akustik/klasik.',
            ],
            [
                'name' => 'Kunci L Truss Rod',
                'type' => 'aksesoris',
                'series_line' => null,
                'wood_spec' => null,
                'price' => 15000,
                'stock_qty' => 25,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => null,
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => '[Harga awal simulasi — sesuaikan] Kunci L untuk penyetelan leher gitar.',
            ],
            [
                'name' => 'Pick Gitar',
                'type' => 'aksesoris',
                'series_line' => null,
                'wood_spec' => null,
                'price' => 5000,
                'stock_qty' => 50,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => null,
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => '[Harga awal simulasi — sesuaikan] Pick gitar akustik.',
            ],
            [
                'name' => 'Senar String (Steel)',
                'type' => 'aksesoris',
                'series_line' => null,
                'wood_spec' => null,
                'price' => 45000,
                'stock_qty' => 20,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => null,
                'photo_url' => null,
                'is_bundle_item' => true,
                'description' => '[Harga awal simulasi — sesuaikan] Satu set senar akustik steel.',
            ],
            [
                'name' => 'Senar Nilon',
                'type' => 'aksesoris',
                'series_line' => null,
                'wood_spec' => null,
                'price' => 45000,
                'stock_qty' => 20,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => null,
                'photo_url' => null,
                'is_bundle_item' => true,
                'description' => '[Harga awal simulasi — sesuaikan] Satu set senar gitar klasik nilon.',
            ],
            [
                'name' => 'Upgrade Pickup Preamp',
                'type' => 'jasa',
                'series_line' => null,
                'wood_spec' => null,
                'price' => 180000,
                'stock_qty' => 9,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => null,
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => '[Harga awal simulasi — sesuaikan] Opsi up-selling penambahan pickup preamp siap panggung.',
            ],
            [
                'name' => 'Jasa Setting / Setup Gitar',
                'type' => 'jasa',
                'series_line' => null,
                'wood_spec' => null,
                'price' => 50000,
                'stock_qty' => 99,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => null,
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => '[Harga awal simulasi — gratis untuk seluruh member tier Acoustic, Classic, & Maestro saat pembelian gitar].',
            ],
            [
                'name' => 'Jasa Servis Gitar Workshop',
                'type' => 'jasa',
                'series_line' => null,
                'wood_spec' => null,
                'price' => 75000,
                'stock_qty' => 99,
                'stock_status' => 'ready_stock',
                'soundcheck_url' => null,
                'artisan_source' => null,
                'photo_url' => null,
                'is_bundle_item' => false,
                'description' => '[Harga awal simulasi — sesuaikan] Servis dan perawatan gitar langsung di workshop Kec. Baki, Sukoharjo.',
            ],
        ];

        foreach ($products as $product) {
            $product['photo_url'] = $catalogImages[$product['name']];
            $description = $product['description'];

            while (str_starts_with($description, '[Foto ilustrasi — bukan foto produk Bilary]')) {
                $description = ltrim(substr($description, strlen('[Foto ilustrasi — bukan foto produk Bilary]')));
            }

            while (str_starts_with($description, '[Ilustrasi katalog — bukan foto resmi]')) {
                $description = ltrim(substr($description, strlen('[Ilustrasi katalog — bukan foto resmi]')));
            }

            $product['description'] = $illustrationNote.$description;

            Product::firstOrCreate(['name' => $product['name']], $product);
            Product::where('name', $product['name'])->update([
                'photo_url' => $product['photo_url'],
                'description' => $product['description'],
            ]);
        }
    }
}
