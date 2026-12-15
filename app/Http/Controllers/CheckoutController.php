<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\OrderStatusLog;
use App\Services\CashfreeService;
use App\Services\RazorpayService;
use App\Services\ShiprocketService;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmed;

class CheckoutController extends Controller
{
    protected $razorpayService;
    protected $cashfreeService;
    protected $shiprocketService;

    public function __construct(
        RazorpayService $razorpayService,
        CashfreeService $cashfreeService,
        ShiprocketService $shiprocketService
    ) {
        $this->razorpayService = $razorpayService;
        $this->cashfreeService = $cashfreeService;
        $this->shiprocketService = $shiprocketService;
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('oversized-tees')->with('error', 'Your shopping bag is empty.');
        }

        $subtotal = collect($cart)->sum(function($item) {
            return $item['price'] * $item['quantity'];
        });

        // Gift wrapping charge
        $giftWrapCharge = session()->get('gift_wrap', false) ? 199.00 : 0.00;

        // Auto-populate customer info if logged in
        $customer = null;
        $defaultAddress = null;
        if (Auth::check()) {
            $user = Auth::user();
            $customer = $user->customer;
            if ($customer) {
                $defaultAddress = Address::where('customer_id', $customer->id)
                    ->where('is_default', true)
                    ->first() ?: Address::where('customer_id', $customer->id)->first();
            }
        }

        // Applied coupon discount
        $discount = 0;
        $couponCode = session()->get('coupon_code');
        if ($couponCode) {
            $now = now();
            $coupon = Coupon::where('code', $couponCode)
                ->where('is_active', true)
                ->where(function($query) use ($now) {
                    $query->whereNull('start_date')->orWhere('start_date', '<=', $now);
                })
                ->where(function($query) use ($now) {
                    $query->whereNull('end_date')->orWhere('end_date', '>=', $now);
                })
                ->first();

            if ($coupon && ($coupon->limit === null || $coupon->used_count < $coupon->limit)) {
                if ($coupon->type === 'percentage') {
                    $discount = ($subtotal * $coupon->value) / 100;
                } else {
                    $discount = $coupon->value;
                }
            } else {
                session()->forget('coupon_code');
                $couponCode = null;
            }
        }

        $defaultGst = (float) Setting::getVal('gst_rate_default', 18.00);
        $tax = collect($cart)->sum(function($item) use ($defaultGst) {
            $rate = $item['gst_rate'] ?? $defaultGst;
            return $item['price'] * $item['quantity'] * ($rate / 100);
        });
        
        $limit = (float) Setting::getVal('shipping_rate_limit', 1999.00);
        $charge = (float) Setting::getVal('shipping_charge', 99.00);
        $shipping = $subtotal >= $limit ? 0.00 : $charge;
        $total = $subtotal - $discount + $tax + $shipping + $giftWrapCharge;

        $now = now();
        $availableCoupons = Coupon::where('is_active', true)
            ->where(function($query) use ($now) {
                $query->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function($query) use ($now) {
                $query->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->where(function($query) {
                $query->whereNull('limit')->orWhereColumn('used_count', '<', 'limit');
            })
            ->get();

        $razorpayEnabled = Setting::getVal('razorpay_enabled', '1') === '1';
        $cashfreeEnabled = Setting::getVal('cashfree_enabled', '1') === '1';

        return view('checkout', compact(
            'cart', 'subtotal', 'discount', 'tax', 'shipping', 'total',
            'customer', 'defaultAddress', 'giftWrapCharge', 'availableCoupons',
            'razorpayEnabled', 'cashfreeEnabled'
        ));
    }

    public function updateGiftWrap(Request $request)
    {
        $request->validate(['gift_wrap' => 'required|boolean']);
        session()->put('gift_wrap', $request->gift_wrap);
        return response()->json(['success' => true]);
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $now = now();
        $coupon = Coupon::where('code', $request->code)
            ->where('is_active', true)
            ->where(function($query) use ($now) {
                $query->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function($query) use ($now) {
                $query->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired coupon code.']);
        }

        if ($coupon->limit !== null && $coupon->used_count >= $coupon->limit) {
            return response()->json(['success' => false, 'message' => 'This coupon usage limit has been reached.']);
        }

        $cart = session()->get('cart', []);
        $subtotal = collect($cart)->sum(function($item) {
            return $item['price'] * $item['quantity'];
        });

        if ($coupon->min_order_value && $subtotal < $coupon->min_order_value) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum purchase of ₹' . number_format($coupon->min_order_value, 2) . ' required to apply this coupon.'
            ]);
        }

        session()->put('coupon_code', $coupon->code);

        return response()->json([
            'success' => true,
            'message' => "Coupon '{$coupon->code}' applied successfully!",
            'code' => $coupon->code,
        ]);
    }

    public function removeCoupon()
    {
        session()->forget('coupon_code');
        return response()->json(['success' => true, 'message' => 'Coupon removed.']);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:20',
            'payment_method' => 'required|in:cod,upi_razorpay,razorpay,cashfree',
        ]);

        // Enforce COD eligibility check on placement
        if ($request->payment_method === 'cod') {
            $pincodeCheck = $this->shiprocketService->checkPincodeServiceability($request->pincode);
            if (!$pincodeCheck['success'] || !$pincodeCheck['cod_available']) {
                return response()->json([
                    'success' => false,
                    'message' => isset($pincodeCheck['message']) ? $pincodeCheck['message'] : 'Cash on Delivery (COD) is not available for this pincode. Please choose online payment.'
                ]);
            }
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return response()->json(['success' => false, 'message' => 'Your shopping bag is empty.']);
        }

        $subtotal = collect($cart)->sum(function($item) {
            return $item['price'] * $item['quantity'];
        });

        // Check if customer exists or create guest profile
        $customerId = null;
        if (Auth::check()) {
            $customer = Auth::user()->customer;
            if (!$customer) {
                $names = explode(' ', Auth::user()->name, 2);
                $customer = Customer::create([
                    'user_id' => Auth::user()->id,
                    'first_name' => $names[0] ?? 'User',
                    'last_name' => $names[1] ?? 'Customer',
                    'email' => Auth::user()->email,
                    'phone' => $request->phone,
                    'status' => 'active',
                ]);
            }
            $customerId = $customer->id;
        } else {
            $customer = Customer::where('email', $request->email)->first();
            if (!$customer) {
                $names = explode(' ', $request->name, 2);
                $customer = Customer::create([
                    'first_name' => $names[0] ?? 'Guest',
                    'last_name' => $names[1] ?? 'Customer',
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'status' => 'active',
                ]);
            }
            $customerId = $customer->id;
        }

        // Save shipping address inside Address table if it doesn't exist
        $address = Address::where('customer_id', $customerId)
            ->where('address_line_1', $request->address)
            ->where('postal_code', $request->pincode)
            ->first();

        if (!$address) {
            $address = Address::create([
                'customer_id' => $customerId,
                'address_line_1' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'postal_code' => $request->pincode,
                'country' => 'India',
                'is_default' => Address::where('customer_id', $customerId)->count() === 0
            ]);
        }
        $addressId = $address->id;

        // Discount calculations
        $discount = 0;
        $couponCode = session()->get('coupon_code');
        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->where('is_active', true)->first();
            if ($coupon) {
                if ($coupon->type === 'percentage') {
                    $discount = ($subtotal * $coupon->value) / 100;
                } else {
                    $discount = $coupon->value;
                }
            }
        }

        $giftWrapCharge = session()->get('gift_wrap', false) ? 199.00 : 0.00;
        
        $defaultGst = (float) Setting::getVal('gst_rate_default', 18.00);
        $tax = collect($cart)->sum(function($item) use ($defaultGst) {
            $rate = $item['gst_rate'] ?? $defaultGst;
            return $item['price'] * $item['quantity'] * ($rate / 100);
        });

        $limit = (float) Setting::getVal('shipping_rate_limit', 1999.00);
        $charge = (float) Setting::getVal('shipping_charge', 99.00);
        $shipping = $subtotal >= $limit ? 0.00 : $charge;
        $total = $subtotal - $discount + $tax + $shipping + $giftWrapCharge;

        $orderNumber = 'DV-' . strtoupper(Str::random(10));

        $dbPaymentMethod = match ($request->payment_method) {
            'cod' => 'cod',
            'cashfree' => 'cashfree',
            default => 'razorpay',
        };

        $order = DB::transaction(function () use ($customerId, $addressId, $orderNumber, $subtotal, $discount, $tax, $shipping, $total, $couponCode, $dbPaymentMethod, $cart) {
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_id' => $customerId,
                'billing_address_id' => $addressId,
                'shipping_address_id' => $addressId,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $dbPaymentMethod,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_charge' => $shipping,
                'tax' => $tax,
                'total' => $total,
                'coupon_code' => $couponCode,
                'notes' => $dbPaymentMethod === 'cod'
                    ? 'Cash on delivery requested.'
                    : 'Prepaid online payment via ' . strtoupper($dbPaymentMethod) . ' processing.',
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_name' => $item['name'],
                    'product_sku' => $item['id'] . '-' . Str::random(4),
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['price'] * $item['quantity']
                ]);
            }

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'comment' => 'Order created successfully.'
            ]);

            return $order;
        });

        // Handle Cash on delivery immediately
        if ($request->payment_method === 'cod') {
            // Allocate logistics delivery shipment
            $shipment = $this->shiprocketService->createShipment($order);
            if ($shipment['success']) {
                $order->update([
                    'tracking_number' => $shipment['tracking_number'],
                    'courier_name' => $shipment['courier_name'],
                    'shipping_status' => 'scheduled'
                ]);

                OrderStatusLog::create([
                    'order_id' => $order->id,
                    'status' => 'confirmed',
                    'comment' => "Logistics dispatched via {$shipment['courier_name']} (Tracking: {$shipment['tracking_number']})"
                ]);
            }

            // Increment coupon usage
            if ($order->coupon_code) {
                Coupon::where('code', $order->coupon_code)->increment('used_count');
            }

            session()->forget(['cart', 'coupon_code', 'gift_wrap']);
            session()->put('last_order_number', $order->order_number);

            // Send Order Confirmation Email
            try {
                if ($order->customer && $order->customer->email) {
                    Mail::to($order->customer->email)->send(new OrderConfirmed($order));
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Order Confirmation Email failed: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'payment_required' => false,
                'redirect_url' => route('confirmation')
            ]);
        }

        // Initialize Cashfree session for Cashfree payments
        if ($dbPaymentMethod === 'cashfree') {
            $cfOrder = $this->cashfreeService->createOrder(
                $total,
                $order->order_number,
                $request->name,
                $request->email,
                $request->phone,
                route('checkout.cashfree-callback')
            );

            session()->put('cashfree_order_' . $cfOrder['cf_order_id'], $order->id);

            return response()->json([
                'success' => true,
                'gateway' => 'cashfree',
                'payment_required' => true,
                'order_id' => $order->id,
                'cf_order_id' => $cfOrder['cf_order_id'],
                'payment_session_id' => $cfOrder['payment_session_id'],
                'environment' => $cfOrder['environment'],
                'is_mock' => $cfOrder['is_mock'],
                'customer_name' => $request->name,
                'customer_email' => $request->email,
                'customer_phone' => $request->phone,
            ]);
        }

        // Initialize Razorpay details for Razorpay payments
        $razorpayOrder = $this->razorpayService->createOrder($total, $order->order_number);

        return response()->json([
            'success' => true,
            'gateway' => 'razorpay',
            'payment_required' => true,
            'order_id' => $order->id,
            'razorpay_order_id' => $razorpayOrder['id'],
            'amount' => $razorpayOrder['amount'],
            'key_id' => $this->razorpayService->getKeyId(),
            'customer_name' => $request->name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'gateway' => 'nullable|in:razorpay,cashfree',
            'cf_order_id' => 'nullable|string',
            'razorpay_payment_id' => 'nullable|string',
            'razorpay_order_id' => 'nullable|string',
            'razorpay_signature' => 'nullable|string',
        ]);

        $order = Order::findOrFail($request->order_id);
        $gateway = $request->input('gateway') ?: ($order->payment_method === 'cashfree' ? 'cashfree' : 'razorpay');

        if ($gateway === 'cashfree') {
            $cfOrderId = (string) $request->input('cf_order_id', $order->order_number);
            $result = $this->cashfreeService->verifyOrderStatus($cfOrderId);
            if (!empty($result['verified'])) {
                $this->finalizePaidOrder($order, 'Cashfree');
                return response()->json(['success' => true]);
            }
            return response()->json(['success' => false, 'message' => 'Cashfree payment verification failed.']);
        }

        if (!$this->razorpayService->isMockMode()) {
            $request->validate([
                'razorpay_payment_id' => 'required|string',
                'razorpay_order_id' => 'required|string',
                'razorpay_signature' => 'required|string',
            ]);
            $verified = $this->razorpayService->verifySignature(
                $request->razorpay_payment_id,
                $request->razorpay_order_id,
                $request->razorpay_signature
            );
        } else {
            $verified = true;
        }

        if ($verified) {
            $this->finalizePaidOrder($order, 'Razorpay');
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Payment signature verification failed.']);
    }

    public function cashfreeCallback(Request $request)
    {
        $cfOrderId = (string) $request->query('cf_order_id', $request->query('order_id', ''));
        if ($cfOrderId === '') {
            return redirect()->route('checkout')->with('error', 'Missing Cashfree order reference.');
        }

        $orderId = session()->get('cashfree_order_' . $cfOrderId);
        $order = $orderId
            ? Order::find($orderId)
            : Order::where('order_number', explode('_', $cfOrderId)[0])->first();

        if (!$order) {
            return redirect()->route('checkout')->with('error', 'Order record not found for Cashfree verification.');
        }

        if ($order->payment_status === 'paid') {
            session()->put('last_order_number', $order->order_number);
            return redirect()->route('confirmation');
        }

        $result = $this->cashfreeService->verifyOrderStatus($cfOrderId);
        if (!empty($result['verified'])) {
            $this->finalizePaidOrder($order, 'Cashfree');
            return redirect()->route('confirmation');
        }

        return redirect()->route('checkout')->with('error', 'Cashfree payment could not be verified. Please try again.');
    }

    private function finalizePaidOrder(Order $order, string $gatewayLabel): void
    {
        if ($order->payment_status === 'paid') {
            session()->forget(['cart', 'coupon_code', 'gift_wrap']);
            session()->put('last_order_number', $order->order_number);
            return;
        }

        DB::transaction(function () use ($order, $gatewayLabel) {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'notes' => "Payment verified successfully via {$gatewayLabel}.",
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => 'confirmed',
                'comment' => "Payment captured via {$gatewayLabel}. Order is confirmed.",
            ]);

            if ($order->coupon_code) {
                Coupon::where('code', $order->coupon_code)->increment('used_count');
            }
        });

        $shipment = $this->shiprocketService->createShipment($order);
        if ($shipment['success']) {
            $order->update([
                'tracking_number' => $shipment['tracking_number'],
                'courier_name' => $shipment['courier_name'],
                'shipping_status' => 'scheduled',
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => 'confirmed',
                'comment' => "Shipment scheduled via {$shipment['courier_name']} (Tracking: {$shipment['tracking_number']})",
            ]);
        }

        session()->forget(['cart', 'coupon_code', 'gift_wrap']);
        session()->put('last_order_number', $order->order_number);

        try {
            if ($order->customer && $order->customer->email) {
                Mail::to($order->customer->email)->send(new OrderConfirmed($order));
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Order Confirmation Email failed: ' . $e->getMessage());
        }
    }

    public function confirmation()
    {
        $orderNumber = session()->get('last_order_number');
        if (!$orderNumber) {
            return redirect()->route('home');
        }

        $order = Order::where('order_number', $orderNumber)->with('items')->firstOrFail();

        return view('confirmation', compact('order'));
    }

    public function track(Request $request)
    {
        $trackingNumber = $request->query('number');
        $trackingData = null;
        $order = null;

        if ($trackingNumber) {
            $trackingData = $this->shiprocketService->trackShipment($trackingNumber);
            $order = \App\Models\Order::where('tracking_number', $trackingNumber)->with('statusLogs')->first();
        }

        return view('tracking', compact('trackingNumber', 'trackingData', 'order'));
    }

    public function checkPincode(Request $request)
    {
        $request->validate(['pincode' => 'required|string']);
        $pincode = $request->pincode;
        
        $result = $this->shiprocketService->checkPincodeServiceability($pincode);
        return response()->json($result);
    }
}
