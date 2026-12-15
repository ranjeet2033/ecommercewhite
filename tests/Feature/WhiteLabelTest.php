<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\Brand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhiteLabelTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_can_rebrand_entire_storefront_admin_and_invoice_via_settings(): void
    {
        Brand::resetCache();

        $admin = User::create([
            'name' => 'Admin Owner',
            'email' => 'owner@example.com',
            'password' => bcrypt('secret123'),
            'is_admin' => true,
        ]);

        $cat = Category::create([
            'name' => 'Oversized Tees',
            'slug' => 'oversized-tees',
            'gender' => 'men',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Apex Boxy Heavy Tee',
            'slug' => 'apex-boxy-heavy-tee',
            'category_id' => $cat->id,
            'sku' => 'APX-001',
            'price' => 1199,
            'gender' => 'men',
            'is_active' => true,
            'is_approved' => true,
            'is_new_arrival' => true,
        ]);

        // 1. Settings page renders White-Label fields
        $this->actingAs($admin)->get(route('admin.settings.index'))
            ->assertStatus(200)
            ->assertSee('brand_name')
            ->assertSee('brand_full_name')
            ->assertSee('brand_domain')
            ->assertSee('brand_gstin')
            ->assertSee('brand_primary_color');

        // 2. Rebrand to a completely different buyer company
        $this->actingAs($admin)->post(route('admin.settings.update'), [
            'brand_name' => 'APEX',
            'brand_full_name' => 'Apex Urban Wear Ltd.',
            'brand_tagline' => 'Own The Street',
            'brand_domain' => 'apexwear.co',
            'brand_description' => 'Independent streetwear collective.',
            'brand_currency' => '₹',
            'brand_gstin' => '27AABCA1234F1Z5',
            'brand_primary_color' => '#059669',
            'brand_accent_color' => '#34d399',
            'brand_announcement_men' => 'NEW SEASON ARCHIVE',
            'brand_announcement_women' => 'WOMEN ARCHIVE DROPS',
            'shipping_rate_limit' => '1499',
            'shipping_charge' => '79',
            'gst_rate_default' => '12',
            'store_phone' => '+91 99999 88888',
            'store_whatsapp' => '919999988888',
            'store_email' => 'hello@apexwear.co',
            'store_address' => 'Lower Parel, Mumbai',
            'business_hours' => 'Mon-Sat 10-7',
        ])->assertRedirect(route('admin.settings.index'));

        // 3. Storefront Home reflects new brand identity everywhere without old default strings
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('APEX')
            ->assertSee('Apex Urban Wear Ltd.')
            ->assertSee('apexwear.co')
            ->assertSee('OWN THE STREET')
            ->assertSee('APEX DROP PASS')
            ->assertSee('hello@apexwear.co')
            ->assertSee('#059669')
            ->assertDontSee('JY Collection')
            ->assertDontSee('JYC DROP PASS')
            ->assertDontSee('>JYC<', false);

        // 4. Shop & Admin Login reflect new brand
        $this->get(route('shop'))
            ->assertStatus(200)
            ->assertSee('APEX');

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('APEX');

        // 5. Printable Invoice reflects new company legal details + GSTIN
        $custUser = User::create([
            'name' => 'Buyer User',
            'email' => 'buyer@example.com',
            'password' => bcrypt('secret123'),
            'is_admin' => false,
        ]);
        $customer = Customer::create([
            'user_id' => $custUser->id,
            'first_name' => 'Buyer',
            'last_name' => 'One',
            'email' => 'buyer@example.com',
            'phone' => '9876543210',
        ]);
        $order = Order::create([
            'customer_id' => $customer->id,
            'order_number' => 'APX-1001',
            'subtotal' => 1199,
            'discount' => 0,
            'shipping_charge' => 0,
            'tax' => 0,
            'total' => 1199,
            'status' => 'confirmed',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
        ]);

        $this->actingAs($admin)->get(route('admin.orders.invoice', $order->id))
            ->assertStatus(200)
            ->assertSee('Apex Urban Wear Ltd.')
            ->assertSee('27AABCA1234F1Z5')
            ->assertSee('Lower Parel, Mumbai')
            ->assertSee('hello@apexwear.co')
            ->assertDontSee('JY Collection');

        // 6. Dynamic White-Label CMS Pages (Privacy, Terms, FAQs, About Us, Brand Story & WhatsApp toggle)
        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'shipping_rate_limit' => '1499',
                'shipping_charge' => '79',
                'gst_rate_default' => '12',
                '_cms_present' => '1',
                'whatsapp_enabled' => '0',
                'privacy_policy_content' => 'Apex Wear Privacy Charter — Zero third-party ad sharing.',
                'terms_content' => 'Orders on apexwear.co follow Mumbai jurisdiction.',
                'shipping_policy_content' => "Apex 24h Dispatch across metros.\nTracked Air Cargo included.",
                'returns_policy_content' => "10-Day hassle free size swaps for Apex Club members.",
                'cod_policy_content' => "Instant UPI cashback or verified COD.",
                'faqs_content' => "What GSM is Apex fleece? | Heavyweight 400 GSM brushed loopknit cotton.",
                'about_headline' => 'APEX STUDIO ORIGIN',
                'about_story_p1' => 'Apex Wear engineers precision urban silhouettes in Mumbai.',
                'about_story_p2' => 'Every garment carries batch serialization.',
                'story_headline' => 'APEX CHAPTER ONE',
                'story_quote' => 'Precision cuts meet underground culture.',
                'story_intro' => 'Rohan Mehta and Tara Nair founded Apex in 2026.',
                'story_founders' => "Rohan Mehta | Creative Director\nTara Nair | Head of Textile",
                'story_timeline' => "2026 | The Mumbai Lab | First heavyweight drop sold out in 4 hours.",
            ])
            ->assertRedirect();

        $this->get(route('policies'))
            ->assertStatus(200)
            ->assertSee('Apex Wear Privacy Charter')
            ->assertSee('Orders on apexwear.co follow Mumbai jurisdiction.')
            ->assertSee('Apex 24h Dispatch across metros.')
            ->assertSee('What GSM is Apex fleece?')
            ->assertDontSee('whatsapp-float-btn');

        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('APEX STUDIO ORIGIN')
            ->assertSee('Apex Wear engineers precision urban silhouettes in Mumbai.');

        $this->get(route('brand-story'))
            ->assertStatus(200)
            ->assertSee('APEX CHAPTER ONE')
            ->assertSee('Rohan Mehta')
            ->assertSee('Tara Nair')
            ->assertSee('The Mumbai Lab')
            ->assertDontSee('Naveen Navrange');
    }
}
