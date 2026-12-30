<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndieStageAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_uses_storefront_shell_without_demo_credentials(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('auth-page', false)
            ->assertSee(route('login.store'), false)
            ->assertSee('name="email"', false)
            ->assertDontSee('password123');
    }

    public function test_registration_page_uses_storefront_shell_and_keeps_form_action(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk()
            ->assertSee('auth-page', false)
            ->assertSee(route('register.store'), false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('name="referral_code_input"', false);
    }

    public function test_owner_dashboard_keeps_owner_scope_and_responsive_admin_navigation(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $response = $this->actingAs($owner)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('class="admin-page admin-dashboard-page"', false)
            ->assertSee('admin-menu-toggle', false)
            ->assertSee('id="admin-sidebar"', false)
            ->assertSee('Data Pelanggan &amp; Zoho', false)
            ->assertDontSee('Kelola Produk &amp; Stok', false);
    }

    public function test_admin_dashboard_keeps_operational_navigation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Kelola Produk &amp; Stok', false)
            ->assertSee('Verifikasi Pesanan')
            ->assertSee('Log Notifikasi Email');
    }

    public function test_product_catalog_and_detail_keep_their_storefront_pages(): void
    {
        $product = Product::create([
            'name' => 'Bilary Tes',
            'type' => 'gitar',
            'price' => 550000,
            'stock_qty' => 4,
            'stock_status' => 'ready_stock',
            'photo_url' => '/images/hero-acoustic-guitar.jpg',
        ]);

        $product->description = '[Ilustrasi katalog — bukan foto resmi] [Harga awal simulasi — sesuaikan] Gitar uji katalog.';
        $product->save();

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('catalog-page', false)
            ->assertSee('Bilary Tes')
            ->assertSee('Harga simulasi · konfirmasi ke admin');

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('product-page', false)
            ->assertSee('Harga simulasi · konfirmasi ke admin sebelum checkout.')
            ->assertSee('Tambah ke Keranjang');
    }

    public function test_empty_cart_uses_storefront_shell_and_keeps_catalog_link(): void
    {
        $this->get(route('orders.cart'))
            ->assertOk()
            ->assertSee('cart-page', false)
            ->assertSee('Keranjang Belanja')
            ->assertSee(route('products.index'), false);
    }

    public function test_storefront_navigation_is_collapsed_at_tablet_breakpoint(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('class="home-menu-toggle"', false)
            ->assertSee('aria-controls="site-navigation"', false)
            ->assertSee('id="site-navigation"', false);

        $stylesheet = file_get_contents(public_path('css/bilary.css'));

        $this->assertIsString($stylesheet);
        $this->assertStringContainsString('.storefront-page .nav-links:not(.is-open) { display: none !important; }', $stylesheet);
    }

    public function test_admin_product_pages_keep_crm_navigation_and_form_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('class="admin-page admin-products-page"', false)
            ->assertSee('admin-menu-toggle', false)
            ->assertSee('Kelola Produk, Stok &amp; Soundcheck', false);

        $this->actingAs($admin)
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Nama Produk')
            ->assertSee('Mitra Pengrajin')
            ->assertSee('Tautan Foto Produk');
    }

    public function test_product_catalog_seeder_imports_exported_products_idempotently(): void
    {
        $this->seed(ProductCatalogSeeder::class);

        $this->assertDatabaseCount('products', 14);

        $catalogProducts = Product::query()->get();
        $photoPaths = $catalogProducts->pluck('photo_url');

        $this->assertSame(14, $photoPaths->unique()->count());

        foreach ($photoPaths as $photoPath) {
            $this->assertFileExists(public_path($photoPath));
        }

        $this->assertDatabaseHas('products', [
            'name' => 'Bilary Laras',
            'price' => 400000,
            'stock_qty' => 10,
            'artisan_source' => 'Gitar Cak Bi',
            'photo_url' => '/images/bilary-laras.svg',
        ]);
        $this->assertDatabaseHas('products', [
            'name' => 'Bilary Alun',
            'price' => 515000,
            'stock_qty' => 1,
            'stock_status' => 'menipis',
            'photo_url' => '/images/bilary-alun.svg',
        ]);
        $this->assertDatabaseHas('products', [
            'name' => 'Bilary Sekar',
            'stock_qty' => 7,
            'description' => '[Ilustrasi katalog — bukan foto resmi] Gitar klasik bernuansa lembut dengan senar nilon yang ramah bagi jari pemula.',
            'photo_url' => '/images/bilary-sekar.svg',
        ]);
        $this->assertDatabaseHas('products', [
            'name' => 'Tas Gitar / Gigbag Bilary',
            'photo_url' => '/images/bilary-gigbag.svg',
        ]);
        $this->assertDatabaseHas('products', [
            'name' => 'Capo Gitar',
            'photo_url' => '/images/bilary-capo.svg',
        ]);
        $this->assertDatabaseHas('products', [
            'name' => 'Capo Gitar',
            'price' => 35000,
            'description' => '[Ilustrasi katalog — bukan foto resmi] [Harga awal simulasi — sesuaikan] Capo akustik/klasik.',
            'photo_url' => '/images/bilary-capo.svg',
        ]);

        $this->seed(ProductCatalogSeeder::class);

        $this->assertDatabaseCount('products', 14);
    }
}
