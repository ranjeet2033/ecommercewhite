<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\CashfreeService;
use App\Services\RazorpayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentGatewaysTest extends TestCase
{
    use RefreshDatabase;

    private function createBuyerAndCart(): User
    {
        $user = User::create([
            'name' => 'Test Buyer',
            'email' => 'buyer@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        Customer::create([
            'user_id' => $user->id,
            'first_name' => 'Test',
            'last_name' => 'Buyer',
            'email' => 'buyer@example.com',
            'phone' => '9876543210',
            'status' => 'active',
        ]);

        $cat = Category::create([
            'name' => 'Oversized Tees',
            'slug' => 'oversized-tees',
            'gender' => 'men',
            'is_active' => true,
        ]);

        $prod = Product::create([
            'name' => 'Street Boxy Tee',
            'slug' => 'street-boxy-tee',
            'category_id' => $cat->id,
            'sku' => 'SBT-01',
            'price' => 1299,
            'gender' => 'men',
            'is_active' => true,
            'is_approved' => true,
        ]);

        session()->put('cart', [
            'item1' => [
                'id' => $prod->id,
                'name' => $prod->name,
                'price' => 1299,
                'quantity' => 1,
                'size' => 'L',
                'color' => 'Black',
                'gst_rate' => 5,
                'image' => 'images/cat_tees.jpg',
            ],
        ]);

        return $user;
    }

    public function test_checkout_displays_both_razorpay_and_cashfree_gateways(): void
    {
        $user = $this->createBuyerAndCart();

        $this->actingAs($user)->get(route('checkout'))
            ->assertStatus(200)
            ->assertSee('payRowRazorpay', false)
            ->assertSee('payRowCashfree', false)
            ->assertSee('Razorpay (UPI, Cards, NetBanking)')
            ->assertSee('Cashfree Payments (UPI, Cards, PayLater)')
            ->assertSee('sdk.cashfree.com/js/v3/cashfree.js', false)
            ->assertSee('checkout.razorpay.com/v1/checkout.js', false);
    }

    public function test_razorpay_order_placement_and_verification(): void
    {
        $user = $this->createBuyerAndCart();

        $place = $this->actingAs($user)->postJson(route('checkout.place'), [
            'name' => 'Test Buyer',
            'phone' => '9876543210',
            'email' => 'buyer@example.com',
            'address' => '12 MG Road',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'pincode' => '560001',
            'payment_method' => 'razorpay',
        ]);

        $place->assertStatus(200)
            ->assertJson([
                'success' => true,
                'gateway' => 'razorpay',
                'payment_required' => true,
            ]);

        $orderId = $place->json('order_id');

        $verify = $this->actingAs($user)->postJson(route('checkout.payment-verify'), [
            'order_id' => $orderId,
            'gateway' => 'razorpay',
            'razorpay_payment_id' => 'pay_mock_123',
            'razorpay_order_id' => $place->json('razorpay_order_id'),
            'razorpay_signature' => 'sig_mock',
        ]);

        $verify->assertStatus(200)->assertJson(['success' => true]);

        $order = Order::find($orderId);
        $this->assertEquals('razorpay', $order->payment_method);
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals('confirmed', $order->status);
    }

    public function test_cashfree_order_placement_verification_and_callback(): void
    {
        $user = $this->createBuyerAndCart();

        $place = $this->actingAs($user)->postJson(route('checkout.place'), [
            'name' => 'Test Buyer',
            'phone' => '9876543210',
            'email' => 'buyer@example.com',
            'address' => '12 MG Road',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'pincode' => '560001',
            'payment_method' => 'cashfree',
        ]);

        $place->assertStatus(200)
            ->assertJson([
                'success' => true,
                'gateway' => 'cashfree',
                'payment_required' => true,
            ]);

        $orderId = $place->json('order_id');
        $cfOrderId = $place->json('cf_order_id');
        $this->assertNotEmpty($place->json('payment_session_id'));

        $callback = $this->actingAs($user)->get(route('checkout.cashfree-callback', [
            'cf_order_id' => $cfOrderId,
        ]));

        $callback->assertRedirect(route('confirmation'));

        $order = Order::find($orderId);
        $this->assertEquals('cashfree', $order->payment_method);
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals('confirmed', $order->status);
    }

    public function test_admin_can_configure_razorpay_and_cashfree_keys_in_settings(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
            'is_admin' => true,
        ]);

        $this->actingAs($admin)->post(route('admin.settings.update'), [
            '_payment_settings_present' => '1',
            'shipping_rate_limit' => '1999',
            'shipping_charge' => '99',
            'gst_rate_default' => '12',
            'razorpay_enabled' => '1',
            'razorpay_key_id' => 'rzp_live_abc123',
            'razorpay_key_secret' => 'rzp_secret_xyz',
            'cashfree_enabled' => '1',
            'cashfree_env' => 'production',
            'cashfree_app_id' => 'CF_APP_999',
            'cashfree_secret_key' => 'CF_SECRET_888',
        ])->assertRedirect(route('admin.settings.index'));

        $this->assertEquals('rzp_live_abc123', Setting::getVal('razorpay_key_id'));
        $this->assertEquals('CF_APP_999', Setting::getVal('cashfree_app_id'));
        $this->assertEquals('production', Setting::getVal('cashfree_env'));

        $rzp = new RazorpayService();
        $cf = new CashfreeService();
        $this->assertFalse($rzp->isMockMode());
        $this->assertEquals('rzp_live_abc123', $rzp->getKeyId());
        $this->assertFalse($cf->isMockMode());
        $this->assertEquals('production', $cf->getEnvironment());
    }
}
