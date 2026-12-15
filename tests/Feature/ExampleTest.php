<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->assertFileExists(public_path('favicon.svg'));
        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertFileExists(public_path('favicon-32x32.png'));
        $this->assertFileExists(public_path('favicon.png'));
        $this->assertFileExists(public_path('apple-touch-icon.png'));
        $this->assertFileExists(public_path('images/logo.png'));
        $this->assertFileExists(public_path('images/logo.svg'));
        $this->assertFileExists(public_path('images/jyc-emblem.svg'));
        $this->assertFileExists(public_path('images/hero_studio_1.jpg'));
        $this->assertFileExists(public_path('images/hero_studio_2.jpg'));
        $this->assertFileExists(public_path('images/hero_studio_3.jpg'));

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('JYC');
        $response->assertSee('jycollection.in', false);
        $response->assertSee('jyc-header-brand', false);
        $response->assertSee('images/logo.svg', false);
        $response->assertSee('images/logo.png', false);
        $response->assertSee('favicon.svg', false);
        $response->assertSee('favicon.ico', false);
        $response->assertSee('heroBannerSlider', false);
        $response->assertSee('hero-banner-controls', false);
        $response->assertSee('heroSlideCounter', false);
        $response->assertSee('Shop By Size');
        $response->assertSee('jyc-hero-section', false);
        $response->assertSee('Shop By Collection');
    }

    public function test_genz_streetwear_routes_are_accessible_and_old_boutique_routes_removed(): void
    {
        foreach (['/shop', '/shop?sizes[]=XS', '/shop?sizes[]=M', '/oversized-tees', '/shirts', '/hoodies', '/cargos', '/drop-packs', '/gallery', '/about', '/brand-story', '/contact', '/policies', '/tracking'] as $url) {
            $this->get($url)->assertStatus(200);
        }

        foreach (['/custom-drip', '/sarees', '/suits', '/lehengas', '/bridal-collection', '/bridal-packages', '/makeup-services', '/custom-lehenga'] as $removedUrl) {
            $this->get($removedUrl)->assertStatus(404);
        }
    }

    public function test_admin_panel_pages_render_cleanly(): void
    {
        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertSee('JYC')
            ->assertSee('favicon.svg', false);

        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@jycollection.in',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'status' => 'active',
        ]);

        $menCat = Category::create(['name' => 'Men Hoodie Drop', 'slug' => 'men-hoodie-drop', 'gender' => 'men', 'is_active' => true]);
        Category::create(['name' => 'Women Crop Hoodie', 'slug' => 'women-crop-hoodie', 'gender' => 'women', 'is_active' => true]);

        $editProd = Product::create([
            'name' => 'Dynamic Canvas Hoodie',
            'slug' => 'dynamic-canvas-hoodie',
            'category_id' => $menCat->id,
            'sku' => 'JYC-DCH-1',
            'price' => 2199,
            'material' => 'Heavy Fleece 420 GSM',
            'occasion' => 'Skatepark',
            'gender' => 'men',
            'is_active' => true,
            'is_approved' => true,
        ]);

        foreach (['/admin', '/admin/products', '/admin/products/create', '/admin/products/' . $editProd->id . '/edit', '/admin/orders', '/admin/categories', '/admin/drop-packs', '/admin/gallery', '/admin/settings', '/admin/banners'] as $adminUrl) {
            $this->actingAs($admin)->get($adminUrl)->assertStatus(200);
        }

        // Verify Admin Create & Edit forms render dynamic streetwear lookups and zero legacy boutique strings
        foreach (['/admin/products/create', '/admin/products/' . $editProd->id . '/edit'] as $prodFormUrl) {
            $this->actingAs($admin)->get($prodFormUrl)
                ->assertStatus(200)
                ->assertSee('jycMaterialsList', false)
                ->assertSee('jycOccasionsList', false)
                ->assertSee('jycColorsList', false)
                ->assertSee('liveDiscountBadge', false)
                ->assertSee('generateVariantsBtn', false)
                ->assertSee('Heavy Fleece 420 GSM')
                ->assertSee('Skatepark')
                ->assertDontSee('Kanjivaram')
                ->assertDontSee('Chanderi')
                ->assertDontSee('Dupatta length');
        }

        $this->actingAs($admin)->get('/admin')
            ->assertSee('favicon.svg', false)
            ->assertSee('admin-section-track', false)
            ->assertSee('MEN SECTION')
            ->assertSee('WOMEN SECTION');

        // Switching Admin to Women filters Admin modules to Women only
        $this->actingAs($admin)->from('/admin/categories')->followingRedirects()->get('/admin/section/women')
            ->assertStatus(200)
            ->assertSee('Women Crop Hoodie')
            ->assertDontSee('Men Hoodie Drop');

        // Switching Admin to Men filters Admin modules to Men only
        $this->actingAs($admin)->from('/admin/categories')->followingRedirects()->get('/admin/section/men')
            ->assertStatus(200)
            ->assertSee('Men Hoodie Drop')
            ->assertDontSee('Women Crop Hoodie');
    }

    public function test_product_details_3d_scroll_lookbook_renders(): void
    {
        $category = Category::create([
            'name' => 'Oversized Tees',
            'slug' => 'oversized-tees',
            'is_active' => true,
        ]);

        $product = Product::create([
            'name' => 'Cobalt Cyber Graphic Tee',
            'slug' => 'cobalt-cyber-graphic-tee',
            'description' => '240 GSM heavyweight drop-shoulder cotton.',
            'category_id' => $category->id,
            'sku' => 'JYC-TEE-201',
            'price' => 1299,
            'is_active' => true,
            'is_approved' => true,
        ]);

        \App\Models\ProductImage::create([
            'product_id' => $product->id,
            'file_path' => 'images/prod_acid_tee.jpg',
            'type' => 'image',
            'is_primary' => true,
            'sort_order' => 0,
        ]);
        \App\Models\ProductImage::create([
            'product_id' => $product->id,
            'file_path' => 'images/fabric_gsm.jpg',
            'type' => 'image',
            'is_primary' => false,
            'sort_order' => 1,
        ]);

        $this->get('/product/' . $product->slug)
            ->assertStatus(200)
            ->assertSee('Cobalt Cyber Graphic Tee')
            ->assertSee('jyc3dStage', false)
            ->assertSee('pdpThumbStrip', false)
            ->assertSee('VIEW 01')
            ->assertSee('VIEW 02')
            ->assertSee('ADD TO BAG');
    }

    public function test_public_pages_render_dynamic_database_products(): void
    {
        $category = Category::create([
            'name' => 'Street Jackets',
            'slug' => 'street-jackets',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $product = Product::create([
            'name' => 'Titan Boxy Bomber',
            'slug' => 'titan-boxy-bomber',
            'description' => '380 GSM heavyweight canvas shell.',
            'category_id' => $category->id,
            'sku' => 'JYC-JKT-301',
            'price' => 2499,
            'material' => 'Heavy Canvas',
            'occasion' => 'Night-Out',
            'is_featured' => true,
            'is_best_seller' => true,
            'is_active' => true,
            'is_approved' => true,
        ]);

        \App\Models\ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'JYC-JKT-301-XL',
            'size' => 'XL',
            'color' => 'Charcoal',
            'stock' => 10,
        ]);

        \App\Models\Gallery::create([
            'title' => 'Tokyo Night Bomber Look',
            'category' => 'jackets',
            'image_path' => 'images/cat_hoodies.svg',
            'is_video' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        \App\Models\Setting::updateOrCreate(['key' => 'shipping_rate_limit'], ['value' => '1499']);
        \App\Models\Setting::updateOrCreate(['key' => 'shipping_fee'], ['value' => '79']);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('jyc-hero-dock', false)
            ->assertSee('Titan Boxy Bomber')
            ->assertSee('Street Jackets')
            ->assertSee('Tokyo Night Bomber Look')
            ->assertSee('1,499');

        $this->get('/shop')
            ->assertStatus(200)
            ->assertSee('Titan Boxy Bomber')
            ->assertSee('Heavy Canvas')
            ->assertSee('Night-Out')
            ->assertSee('STREET JACKETS');

        $this->get('/gallery')
            ->assertStatus(200)
            ->assertSee('Tokyo Night Bomber Look')
            ->assertSee('JACKETS');

        $this->get('/about')->assertStatus(200)->assertSee('Titan Boxy Bomber');
        $this->get('/brand-story')->assertStatus(200)->assertSee('Titan Boxy Bomber');
        $this->get('/drop-packs')->assertStatus(200)->assertSee('Titan Boxy Bomber');
        $this->get('/policies')->assertStatus(200)->assertSee('1,499')->assertSee('79');
    }

    public function test_complete_men_and_women_separation_across_storefront(): void
    {
        foreach ([
            'public/images/women_hero_studio.jpg',
            'public/images/women_cat_baby_tees.jpg',
            'public/images/women_cat_tops.jpg',
            'public/images/women_cat_hoodies.jpg',
            'public/images/women_cat_cargos.jpg',
            'public/images/women_prod_tee_red.jpg',
            'public/images/women_prod_tee_pink.jpg',
            'public/images/women_prod_track_pants.jpg',
        ] as $assetPath) {
            $this->assertFileExists(base_path($assetPath));
        }

        $menCat = Category::create([
            'name' => 'Men Cuban Shirts',
            'slug' => 'men-cuban-shirts',
            'gender' => 'men',
            'is_active' => true,
        ]);
        $womenCat = Category::create([
            'name' => 'Women Baby Tees',
            'slug' => 'women-baby-tees',
            'gender' => 'women',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Men Onyx Resort Shirt',
            'slug' => 'men-onyx-resort-shirt',
            'category_id' => $menCat->id,
            'sku' => 'JYC-M-101',
            'price' => 1499,
            'gender' => 'men',
            'is_featured' => true,
            'is_best_seller' => true,
            'is_active' => true,
            'is_approved' => true,
        ]);

        Product::create([
            'name' => 'Women Cherry Sculpt Baby Tee',
            'slug' => 'women-cherry-sculpt-baby-tee',
            'category_id' => $womenCat->id,
            'sku' => 'JYC-W-201',
            'price' => 899,
            'gender' => 'women',
            'is_featured' => true,
            'is_best_seller' => true,
            'is_active' => true,
            'is_approved' => true,
        ]);

        \App\Models\BridalPackage::create([
            'name' => 'Men Street Pack',
            'slug' => 'men-street-pack',
            'price' => 2499,
            'gender' => 'men',
            'is_active' => true,
        ]);
        \App\Models\BridalPackage::create([
            'name' => 'Women Studio Pack',
            'slug' => 'women-studio-pack',
            'price' => 2199,
            'gender' => 'women',
            'is_active' => true,
        ]);

        \App\Models\Gallery::create([
            'title' => 'Men Onyx Fit',
            'category' => 'shirts',
            'image_path' => 'images/cat_shirts.svg',
            'gender' => 'men',
            'is_active' => true,
        ]);
        \App\Models\Gallery::create([
            'title' => 'Women Cherry Fit',
            'category' => 'baby-tees',
            'image_path' => 'images/women_cat_baby_tees.jpg',
            'gender' => 'women',
            'is_active' => true,
        ]);

        // 1. Men store shows ONLY Men items
        $this->followingRedirects()->get('/gender/men')
            ->assertStatus(200)
            ->assertSee('jyc-gender-switch-track', false)
            ->assertSee('New Arrivals • Men')
            ->assertSee('Men Onyx Resort Shirt')
            ->assertSee('Men Cuban Shirts')
            ->assertSee('Men Street Pack')
            ->assertSee('Men Onyx Fit')
            ->assertDontSee('Women Cherry Sculpt Baby Tee')
            ->assertDontSee('Women Baby Tees');

        $this->get('/shop')
            ->assertStatus(200)
            ->assertSee('Men Onyx Resort Shirt')
            ->assertDontSee('Women Cherry Sculpt Baby Tee');

        // 2. Switch to Women from Home -> ONLY Women items appear across Homepage & Storefront
        $this->from('/')->followingRedirects()->get('/gender/women')
            ->assertStatus(200)
            ->assertSee('New Arrivals • Women')
            ->assertSee('Women Cherry Sculpt Baby Tee')
            ->assertSee('Women Baby Tees')
            ->assertSee('Women Studio Pack')
            ->assertSee('Women Cherry Fit')
            ->assertDontSee('Men Onyx Resort Shirt')
            ->assertDontSee('Men Cuban Shirts');

        $this->get('/shop?gender=women')
            ->assertStatus(200)
            ->assertSee('Women Cherry Sculpt Baby Tee')
            ->assertDontSee('Men Onyx Resort Shirt');

        $this->get('/gallery?gender=women')
            ->assertStatus(200)
            ->assertSee('Women Cherry Fit')
            ->assertDontSee('Men Onyx Fit');

        $this->get('/drop-packs?gender=women')
            ->assertStatus(200)
            ->assertSee('Women Studio Pack')
            ->assertDontSee('Men Street Pack');

        $this->get('/about?gender=women')
            ->assertStatus(200)
            ->assertSee('Women Cherry Sculpt Baby Tee')
            ->assertDontSee('Men Onyx Resort Shirt');

        $this->get('/api/products?gender=women')
            ->assertStatus(200)
            ->assertJsonStructure(['html', 'has_more'])
            ->assertSee('Women Cherry Sculpt Baby Tee', false)
            ->assertDontSee('Men Onyx Resort Shirt', false);
    }

    public function test_scroll_pagination_works_across_all_listing_pages(): void
    {
        $cat = Category::create([
            'name' => 'Oversized Tees',
            'slug' => 'oversized-tees',
            'gender' => 'men',
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 10; $i++) {
            Product::create([
                'name' => "Scroll Drop Tee #{$i}",
                'slug' => "scroll-drop-tee-{$i}",
                'category_id' => $cat->id,
                'sku' => "JYC-SCR-{$i}",
                'price' => 999 + ($i * 50),
                'gender' => 'men',
                'is_best_seller' => true,
                'is_active' => true,
                'is_approved' => true,
            ]);

            \App\Models\Gallery::create([
                'title' => "Scroll Look #{$i}",
                'category' => 'tees',
                'image_path' => 'images/prod_acid_tee.jpg',
                'gender' => 'men',
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }

        // Home, Shop, Category, Search, Drop Packs, About, Brand Story, Gallery render scroll sentinels
        foreach (['/', '/shop', '/category/oversized-tees', '/search?q=Scroll', '/drop-packs', '/gallery', '/about', '/brand-story'] as $pageUrl) {
            $this->get($pageUrl)
                ->assertStatus(200)
                ->assertSee('initJycScrollPagination', false);
        }

        // AJAX page 2 on Shop, Category, Search, Drop Packs, Gallery returns clean HTML & pagination JSON
        $this->getJson('/shop?page=2&ajax=1')
            ->assertStatus(200)
            ->assertJsonPath('has_more', false)
            ->assertJsonPath('next_page', 3)
            ->assertSee('Scroll Drop Tee', false);

        $this->getJson('/category/oversized-tees?page=2&ajax=1')
            ->assertStatus(200)
            ->assertJsonPath('has_more', false)
            ->assertSee('Scroll Drop Tee', false);

        $this->getJson('/search?q=Scroll&page=2&ajax=1')
            ->assertStatus(200)
            ->assertJsonPath('has_more', false)
            ->assertSee('Scroll Drop Tee', false);

        $this->getJson('/drop-packs?page=2&ajax=1')
            ->assertStatus(200)
            ->assertJsonPath('has_more', true)
            ->assertSee('Scroll Drop Tee', false);

        $this->getJson('/gallery?page=2&ajax=1')
            ->assertStatus(200)
            ->assertJsonPath('has_more', false)
            ->assertSee('Scroll Look #9', false);
    }

    public function test_admin_drop_packs_complete_crud_and_public_rendering(): void
    {
        $admin = User::create([
            'name' => 'Drop Admin',
            'email' => 'dropadmin@jycollection.in',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'status' => 'active',
        ]);

        // 1. Admin creates a Women Drop Pack cleanly (verifies image column, gender, features, active status)
        $this->actingAs($admin)->post('/admin/drop-packs', [
            'name' => 'Varsity Weekend Combo',
            'price' => 2799,
            'gender' => 'women',
            'features' => 'Oversized Varsity Tee, Parachute Cargo, Sticker Set',
            'description' => 'Complete 2-piece women varsity street set.',
            'is_active' => '1',
        ])->assertRedirect();

        $pack = \App\Models\BridalPackage::where('name', 'Varsity Weekend Combo')->first();
        $this->assertNotNull($pack);
        $this->assertEquals('women', $pack->gender);
        $this->assertTrue((bool) $pack->is_active);
        $this->assertEquals(['Oversized Varsity Tee', 'Parachute Cargo', 'Sticker Set'], $pack->features);

        // 2. Public /drop-packs renders cleanly for Women and allows adding pack to bag
        $this->get('/drop-packs?gender=women')
            ->assertStatus(200)
            ->assertSee('CURATED WOMEN DROP PACKS')
            ->assertSee('Varsity Weekend Combo')
            ->assertSee('Oversized Varsity Tee')
            ->assertSee('ADD PACK TO BAG');

        $this->post('/cart/add-package', ['package_id' => $pack->id])
            ->assertRedirect('/checkout');

        // 3. Admin toggles is_active OFF cleanly (unchecking checkbox submits without is_active)
        $this->actingAs($admin)->put('/admin/drop-packs/' . $pack->id, [
            'name' => 'Varsity Weekend Combo V2',
            'price' => 2899,
            'gender' => 'women',
            'features' => 'Oversized Varsity Tee, Wide Cargo',
            'description' => 'Updated combo description.',
        ])->assertRedirect();

        $pack->refresh();
        $this->assertEquals('Varsity Weekend Combo V2', $pack->name);
        $this->assertFalse((bool) $pack->is_active);

        // Inactive pack does not show publicly
        $this->get('/drop-packs?gender=women')
            ->assertStatus(200)
            ->assertDontSee('Varsity Weekend Combo V2');

        // 4. Admin deletes drop pack cleanly
        $this->actingAs($admin)->delete('/admin/drop-packs/' . $pack->id)
            ->assertRedirect();
        $this->assertDatabaseMissing('bridal_packages', ['id' => $pack->id]);

        // 5. Verify hero banner studio frame renders cleanly on Home
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('jyc-hero-studio-frame', false)
            ->assertSee('jyc-hero-mobile-banner', false);
    }

    public function test_admin_product_and_category_updates_sync_immediately_to_home_sections(): void
    {
        $admin = User::create([
            'name' => 'Sync Admin',
            'email' => 'syncadmin@jycollection.in',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'status' => 'active',
        ]);

        $cat = Category::create([
            'name' => 'Men Original Tees',
            'slug' => 'men-original-tees',
            'gender' => 'men',
            'is_active' => true,
        ]);

        $prodA = Product::create([
            'name' => 'Alpha Trending Tee',
            'slug' => 'alpha-trending-tee',
            'category_id' => $cat->id,
            'sku' => 'JYC-ALP-1',
            'price' => 999,
            'gender' => 'men',
            'is_active' => true,
            'is_approved' => true,
            'is_trending' => true,
            'is_new_arrival' => false,
            'is_best_seller' => false,
            'is_featured' => false,
        ]);

        $prodB = Product::create([
            'name' => 'Beta Arrival Tee',
            'slug' => 'beta-arrival-tee',
            'category_id' => $cat->id,
            'sku' => 'JYC-BET-2',
            'price' => 1199,
            'gender' => 'men',
            'is_active' => true,
            'is_approved' => true,
            'is_trending' => false,
            'is_new_arrival' => true,
            'is_best_seller' => true,
            'is_featured' => false,
        ]);

        // Admin moves Beta to Trending, updates Alpha to New Arrival & Handpicked Best Seller with new price/title
        $this->actingAs($admin)->put('/admin/products/' . $prodB->id, [
            'name' => 'Beta Trending Tee Updated',
            'gender' => 'men',
            'category_id' => $cat->id,
            'price' => 1249,
            'is_active' => '1',
            'is_approved' => '1',
            'is_trending' => '1',
        ])->assertRedirect('/admin/products');

        $this->actingAs($admin)->put('/admin/products/' . $prodA->id, [
            'name' => 'Alpha Handpicked Arrival Tee',
            'gender' => 'men',
            'category_id' => $cat->id,
            'price' => 1399,
            'is_active' => '1',
            'is_approved' => '1',
            'is_new_arrival' => '1',
            'is_best_seller' => '1',
        ])->assertRedirect('/admin/products');

        // Admin edits Category title for Shop By Collection
        $this->actingAs($admin)->put('/admin/categories/' . $cat->id, [
            'name' => 'Men Updated Tees Capsule',
            'gender' => 'men',
            'description' => 'Updated capsule description.',
        ])->assertRedirect();

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200)
            ->assertSee('Beta Trending Tee Updated')
            ->assertSee('Alpha Handpicked Arrival Tee')
            ->assertSee('1,399')
            ->assertSee('Men Updated Tees Capsule')
            ->assertDontSee('Men Original Tees');

        // Extract Trending Now rail HTML and verify ONLY Beta Trending Tee Updated is in Trending Now (Alpha had is_trending turned off)
        $html = $homeResponse->getContent();
        preg_match('/id="jycTrendingRail".*?<\/section>/s', $html, $trendingMatch);
        $this->assertNotEmpty($trendingMatch);
        $this->assertStringContainsString('Beta Trending Tee Updated', $trendingMatch[0]);
        $this->assertStringNotContainsString('Alpha Handpicked Arrival Tee', $trendingMatch[0]);

        // Verify unapproving a product hides it from homepage immediately
        $this->actingAs($admin)->put('/admin/products/' . $prodA->id, [
            'name' => 'Alpha Handpicked Arrival Tee',
            'gender' => 'men',
            'category_id' => $cat->id,
            'price' => 1399,
            'is_active' => '1',
            // is_approved intentionally omitted (unapproved)
        ])->assertRedirect('/admin/products');

        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('Alpha Handpicked Arrival Tee');
    }
}
