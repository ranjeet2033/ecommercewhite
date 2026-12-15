<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Banner;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Review;
use App\Models\Wishlist;
use App\Models\WalletTransaction;
use App\Models\Collection;
use App\Models\Tag;
use App\Models\ProductQuestion;
use App\Models\Coupon;
use App\Models\BridalPackage;
use App\Models\Appointment;
use App\Models\Measurement;
use App\Models\CustomDesignRequest;
use App\Models\Setting;
use Carbon\Carbon;

class MockDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories
        $categories = [
            ['name' => 'Oversized Tees', 'slug' => 'oversized-tees', 'description' => '240 GSM drop-shoulder tees, acid washes, and puff-print graphics.', 'image' => 'images/cat_tees.jpg', 'is_active' => true],
            ['name' => 'Gen-Z Shirts', 'slug' => 'shirts', 'description' => 'Cuban collar camp shirts, corduroy overshirts, and boxy checks.', 'image' => 'images/cat_shirts.svg', 'is_active' => true],
            ['name' => 'Hoodies & Sweats', 'slug' => 'hoodies', 'description' => '400 GSM French terry boxy hoodies, zip-ups, and street crewnecks.', 'image' => 'images/cat_hoodies.svg', 'is_active' => true],
            ['name' => 'Cargos & Denim', 'slug' => 'cargos', 'description' => '6-pocket tactical cargos, parachute pants, and wide-leg denim.', 'image' => 'images/cat_cargos.svg', 'is_active' => true],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 2. Brands
        Brand::firstOrCreate(['slug' => 'jyc-lab'], ['name' => 'JYC LAB']);
        Brand::firstOrCreate(['slug' => 'street-archive'], ['name' => 'STREET ARCHIVE']);

        // 3. Banners
        if (Banner::count() === 0) {
            Banner::create([
                'title' => 'New Arrivals // Season 01',
                'subtitle' => 'Everyday Gen-Z Choice • 240 GSM Heavyweight Tees & Fits',
                'image_path' => 'images/hero_studio_1.jpg',
                'btn_text' => 'SHOP NEW ARRIVALS',
                'btn_link' => '/oversized-tees',
                'sort_order' => 1,
                'is_active' => true,
            ]);
            Banner::create([
                'title' => 'Cuban Shirts & Acid Washes',
                'subtitle' => 'Campus Rotation • Relaxed Camp Collars & Vintage Prints',
                'image_path' => 'images/hero_studio_2.jpg',
                'btn_text' => 'EXPLORE SHIRTS',
                'btn_link' => '/shirts',
                'sort_order' => 2,
                'is_active' => true,
            ]);
            Banner::create([
                'title' => 'Boxy Hoodies & Drop Packs',
                'subtitle' => '400 GSM Fleece + Parachute Cargos • Save up to 25%',
                'image_path' => 'images/hero_studio_3.jpg',
                'btn_text' => 'SHOP DROP PACKS',
                'btn_link' => '/drop-packs',
                'sort_order' => 3,
                'is_active' => true,
            ]);
        }

        // 4. Customers
        $customers = [
            ['first_name' => 'Aarav', 'last_name' => 'Mehta', 'email' => 'aarav@example.com', 'phone' => '9876543210', 'wallet_balance' => 300.00, 'reward_points' => 120],
            ['first_name' => 'Kabir', 'last_name' => 'Malhotra', 'email' => 'kabir@example.com', 'phone' => '8765432109', 'wallet_balance' => 0.00, 'reward_points' => 50],
            ['first_name' => 'Rohan', 'last_name' => 'Verma', 'email' => 'rohan@example.com', 'phone' => '7654321098', 'wallet_balance' => 500.00, 'reward_points' => 240],
        ];

        $customerModels = [];
        foreach ($customers as $cust) {
            $customerModels[] = Customer::firstOrCreate(['email' => $cust['email']], $cust);
        }

        // 5. Orders for Dashboard Charts
        if (Order::count() === 0) {
            $sampleOrderNames = [
                'Acid Wash Volt Backprint Tee',
                'Sage Geometric Cuban Collar Shirt',
                'Volt Trim 400 GSM Boxy Hoodie',
                'Jet-Black 6-Pocket Parachute Cargo',
                'Dark Checkered Flannel Overshirt',
            ];
            for ($i = 0; $i < 24; $i++) {
                $customer = $customerModels[array_rand($customerModels)];
                $date = Carbon::now()->subDays(rand(1, 180));
                $subtotal = rand(999, 4999);
                $discount = rand(0, 1) ? 200 : 0;
                $tax = round($subtotal * 0.18, 2);
                $shipping = $subtotal >= 1999 ? 0 : 99;
                $total = $subtotal - $discount + $tax + $shipping;

                $status = 'delivered';
                if ($i < 3) $status = 'pending';
                elseif ($i < 6) $status = 'confirmed';

                $order = Order::create([
                    'order_number' => 'DV-' . strtoupper(Str::random(8)),
                    'customer_id' => $customer->id,
                    'status' => $status,
                    'payment_status' => $status === 'pending' ? 'unpaid' : 'paid',
                    'payment_method' => array_rand(['cod' => 1, 'razorpay' => 1]),
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'shipping_charge' => $shipping,
                    'tax' => $tax,
                    'total' => $total,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_name' => $sampleOrderNames[array_rand($sampleOrderNames)],
                    'product_sku' => 'DV-' . rand(100, 999),
                    'quantity' => rand(1, 2),
                    'price' => $subtotal,
                    'total' => $subtotal,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }
        }

        // 6. Addresses & Wallet
        foreach ($customerModels as $c) {
            Address::firstOrCreate(
                ['customer_id' => $c->id],
                [
                    'address_line_1' => 'Hostel Block ' . rand(1, 9) . ', Street Hub',
                    'address_line_2' => 'Indiranagar',
                    'city' => 'Bengaluru',
                    'state' => 'Karnataka',
                    'postal_code' => '560038',
                    'country' => 'India',
                    'is_default' => true,
                ]
            );

            if ($c->wallet_balance > 0 && WalletTransaction::where('customer_id', $c->id)->count() === 0) {
                WalletTransaction::create([
                    'customer_id' => $c->id,
                    'amount' => $c->wallet_balance,
                    'type' => 'deposit',
                    'description' => 'JYC welcome drop credit',
                ]);
            }
        }

        // 7. Collections & Tags
        Collection::firstOrCreate(['slug' => 'drop-01-urban-volt'], [
            'name' => 'Drop 01: Urban Volt',
            'description' => 'Heavyweight 240–400 GSM boxy tees, hoodies, and tactical cargos.',
        ]);
        Collection::firstOrCreate(['slug' => 'campus-skate-edit'], [
            'name' => 'Campus & Skate Edit',
            'description' => 'Breezy Cuban collar shirts, flannel shackets, and wide-leg fits.',
        ]);

        foreach (['240-GSM', 'Oversized', 'Acid-Wash', 'Cuban-Collar', 'Parachute-Fit'] as $tagName) {
            Tag::firstOrCreate(['slug' => Str::slug($tagName)], ['name' => $tagName]);
        }

        // 8. Coupons
        Coupon::firstOrCreate(['code' => 'DRIP15'], [
            'type' => 'percentage',
            'value' => 15.00,
            'min_order_value' => 1999.00,
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addYear(),
            'limit' => 200,
            'is_active' => true,
        ]);

        Coupon::firstOrCreate(['code' => 'CAMPUS300'], [
            'type' => 'fixed',
            'value' => 300.00,
            'min_order_value' => 1499.00,
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addMonths(6),
            'limit' => 500,
            'is_active' => true,
        ]);

        // 9. Drop Packs (stored in bridal_packages table)
        $pack1 = BridalPackage::firstOrCreate(['slug' => 'starter-tee-drop-pack'], [
            'name' => 'Starter Tee Drop Pack',
            'description' => '2x 240 GSM oversized tees plus a minimalist cap at 20% combo savings.',
            'price' => 1999.00,
            'features' => ['2x 240 GSM Oversized Tees', '1x Minimal Street Cap', 'Free Sticker Pack', 'Priority 24h Dispatch'],
            'is_active' => true,
        ]);
        $pack2 = BridalPackage::firstOrCreate(['slug' => 'campus-drip-combo'], [
            'name' => 'Campus Drip Combo',
            'description' => 'Complete campus rotation: Cuban collar shirt, acid-wash graphic tee, and 6-pocket cargos.',
            'price' => 3499.00,
            'features' => ['1x Cuban Collar Resort Shirt', '1x Acid-Wash Graphic Tee', '1x 6-Pocket Parachute Cargo', 'Free Express Shipping'],
            'is_active' => true,
        ]);
        $pack3 = BridalPackage::firstOrCreate(['slug' => 'full-hypebeast-vault'], [
            'name' => 'Full Hypebeast Vault',
            'description' => '400 GSM boxy hoodie, flannel shacket, and tactical wide-leg cargo box.',
            'price' => 5499.00,
            'features' => ['1x 400 GSM Boxy Hoodie', '1x Checkered Flannel Overshirt', '1x Wide-Leg Tactical Cargo', 'Serialized Drop Pass'],
            'is_active' => true,
        ]);

        // 10. Studio Fit Visits, Measurements, Custom Drip Requests
        if (count($customerModels) >= 2 && Appointment::count() === 0) {
            Appointment::create([
                'customer_id' => $customerModels[0]->id,
                'bridal_package_id' => $pack2->id,
                'appointment_date' => Carbon::now()->addDays(4),
                'status' => 'confirmed',
                'notes' => 'Trying out L vs XL boxy shoulder drop for campus fest drop pack.',
            ]);
        }

        if (count($customerModels) > 0 && Measurement::count() === 0) {
            Measurement::create([
                'customer_id' => $customerModels[0]->id,
                'title' => 'My Streetwear Fit Specs',
                'bust' => 42.00,
                'waist' => 32.00,
                'hips' => 40.00,
                'shoulder' => 20.50,
                'chest' => 42.00,
                'sleeve_length' => 9.50,
                'lehenga_length' => 41.00,
                'blouse_length' => 29.00,
                'notes' => 'Prefer relaxed 240 GSM drop-shoulder tee length at 29 inches.',
            ]);
        }

        if (count($customerModels) >= 3 && CustomDesignRequest::count() === 0) {
            CustomDesignRequest::create([
                'customer_id' => $customerModels[2]->id,
                'fabric_preference' => '260 GSM Acid-Wash French Terry Tee',
                'budget_range' => 'College / Fest Squad 15–50 Pcs',
                'design_details' => 'Need 25 custom oversized black tees with volt-lime puff print back graphic for our college tech fest crew.',
                'status' => 'quotation_sent',
                'estimated_price' => 18500.00,
                'estimated_delivery_date' => Carbon::now()->addDays(10),
                'admin_notes' => 'Digital mockup approved. Puff screen quote sent.',
            ]);
        }

        // 11. Store Settings
        $defaultSettings = [
            'shipping_rate_limit' => '1999',
            'shipping_charge' => '99',
            'gst_rate_default' => '18',
            'store_phone' => '+91 91315 51183',
            'store_whatsapp' => '919131551183',
            'store_email' => 'support@jycollection.in',
            'business_hours' => 'Mon - Sat: 10:00 AM - 8:00 PM IST',
            'instagram_url' => 'https://instagram.com/jycollection.in',
            'facebook_url' => 'https://facebook.com/jycollection.in',
            'shiprocket_pickup_location' => 'Primary',
        ];
        foreach ($defaultSettings as $k => $v) {
            Setting::setVal($k, $v);
        }
    }
}
