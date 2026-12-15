<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

Route::get('/gender/{gender}', function (string $gender) {
    $clean = \App\Support\StoreGender::set($gender);

    $prevUrl = url()->previous();
    $prevPath = parse_url($prevUrl, PHP_URL_PATH) ?: '/';
    $safePaths = ['/', '/shop', '/oversized-tees', '/shirts', '/hoodies', '/cargos', '/drop-packs', '/gallery', '/about', '/brand-story', '/contact', '/policies', '/tracking'];

    if (in_array($prevPath, $safePaths, true)) {
        return redirect($prevPath);
    }

    return redirect()->route('home');
})->whereIn('gender', ['men', 'women'])->name('gender.switch');

Route::get('/', function () {
    $gender = \App\Support\StoreGender::current();

    $banners = \App\Models\Banner::where('is_active', true)->forGender($gender)->orderBy('sort_order', 'asc')->get();
    $packages = \App\Models\BridalPackage::where('is_active', true)->forGender($gender)->orderBy('id', 'asc')->get();

    $liveProductBase = \App\Models\Product::where('is_active', true)
        ->where('is_approved', true)
        ->forGender($gender)
        ->with(['images', 'variants', 'category']);

    $hasNewArrivals = (clone $liveProductBase)->where('is_new_arrival', true)->exists();
    $initialProducts = (clone $liveProductBase)
        ->when($hasNewArrivals, fn($q) => $q->where('is_new_arrival', true))
        ->latest('updated_at')
        ->latest('id')
        ->paginate(8);

    $hasTrending = (clone $liveProductBase)->where('is_trending', true)->exists();
    $trendingProducts = (clone $liveProductBase)
        ->when($hasTrending, fn($q) => $q->where('is_trending', true))
        ->latest('updated_at')
        ->latest('id')
        ->limit(8)
        ->get();

    $categories = \App\Models\Category::where('is_active', true)
        ->forGender($gender)
        ->withCount(['products' => function ($q) use ($gender) {
            $q->where('is_active', true)->where('is_approved', true)->where('gender', $gender);
        }])
        ->with(['products' => function ($q) use ($gender) {
            $q->where('is_active', true)->where('is_approved', true)->where('gender', $gender)->with(['images', 'variants', 'category'])->latest('updated_at')->latest('id')->limit(4);
        }])
        ->orderBy('id', 'asc')
        ->get()
        ->keyBy('slug');

    $dockProducts = (clone $liveProductBase)
        ->orderByDesc('is_featured')
        ->orderByDesc('is_best_seller')
        ->latest('updated_at')
        ->limit(3)
        ->get();

    $spotlightProducts = (clone $liveProductBase)
        ->orderByDesc('is_featured')
        ->orderByDesc('is_best_seller')
        ->latest('updated_at')
        ->limit(6)
        ->get();

    $hasHandpicked = (clone $liveProductBase)
        ->where(fn($q) => $q->where('is_best_seller', true)->orWhere('is_featured', true))
        ->exists();
    $handpickedProducts = (clone $liveProductBase)
        ->when($hasHandpicked, fn($q) => $q->where(fn($sub) => $sub->where('is_best_seller', true)->orWhere('is_featured', true)))
        ->orderByDesc('is_best_seller')
        ->orderByDesc('is_featured')
        ->latest('updated_at')
        ->latest('id')
        ->limit(4)
        ->get();

    $tabProducts = $categories->flatMap(fn($cat) => $cat->products)->unique('id')->values();
    if ($tabProducts->isEmpty()) {
        $tabProducts = $initialProducts->getCollection();
    }

    $sizeOrder = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
    $availableSizes = \App\Models\ProductVariant::whereHas('product', fn($q) => $q->where('is_active', true)->where('is_approved', true)->where('gender', $gender))
        ->pluck('size')
        ->filter()
        ->unique()
        ->sortBy(function ($sz) use ($sizeOrder) {
            $idx = array_search(strtoupper($sz), $sizeOrder, true);
            return $idx === false ? 99 : $idx;
        })
        ->values();
    if ($availableSizes->isEmpty()) {
        $availableSizes = collect($sizeOrder);
    }

    $homeGalleries = \App\Models\Gallery::where('is_active', true)->forGender($gender)->orderBy('sort_order', 'asc')->limit(6)->get();
    $homeReels = \App\Models\Reel::where('is_active', true)
        ->forGender($gender)
        ->with(['product.images'])
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'desc')
        ->get();
    $homeReviews = \App\Models\Review::where('is_approved', true)
        ->whereHas('product', fn($q) => $q->where('gender', $gender))
        ->with(['customer', 'product'])
        ->latest()
        ->limit(2)
        ->get();

    return view('home', compact(
        'banners',
        'packages',
        'initialProducts',
        'trendingProducts',
        'categories',
        'dockProducts',
        'availableSizes',
        'spotlightProducts',
        'handpickedProducts',
        'tabProducts',
        'homeGalleries',
        'homeReels',
        'homeReviews'
    ));
})->name('home');

Route::get('/sitemap.xml', function () {
    $products = \App\Models\Product::where('is_active', true)->where('is_approved', true)->latest('updated_at')->get(['slug', 'updated_at']);
    $categories = \App\Models\Category::where('is_active', true)->get(['slug', 'updated_at']);
    $staticUrls = [
        route('home'),
        route('shop'),
        route('drop-packs'),
        route('gallery'),
        route('about'),
        route('brand-story'),
        route('contact'),
        route('policies'),
    ];

    return response()->view('sitemap', compact('products', 'categories', 'staticUrls'))
        ->header('Content-Type', 'application/xml; charset=utf-8');
})->name('sitemap');

Route::get('/shop', [CatalogController::class, 'shop'])->name('shop');

Route::get('/api/products', [CatalogController::class, 'apiProducts'])->name('api.products');

// Search Route
Route::get('/search', [CatalogController::class, 'search'])->name('search');

// Catalog Routes (Gen-Z Boys Streetwear)
Route::get('/oversized-tees', [CatalogController::class, 'oversizedTees'])->name('oversized-tees');
Route::get('/shirts', [CatalogController::class, 'shirts'])->name('shirts');
Route::get('/hoodies', [CatalogController::class, 'hoodies'])->name('hoodies');
Route::get('/cargos', [CatalogController::class, 'cargos'])->name('cargos');
Route::get('/category/{slug}', [CatalogController::class, 'categoryBySlug'])->name('category.show');
Route::get('/drop-packs', [CatalogController::class, 'dropPacks'])->name('drop-packs');
Route::post('/cart/add-package', [CartController::class, 'addPackage'])->name('cart.add-package');

Route::get('/product/{slug}', [CatalogController::class, 'showProduct'])->name('product.show');
Route::post('/product/{id}/question', [CatalogController::class, 'submitQuestion'])->name('product.question.submit');

Route::get('/gallery', [CatalogController::class, 'gallery'])->name('gallery');
Route::get('/about', function () {
    $gender = \App\Support\StoreGender::current();
    $productCount = \App\Models\Product::where('is_active', true)->forGender($gender)->count();
    $categoryCount = \App\Models\Category::where('is_active', true)->forGender($gender)->count();
    $packCount = \App\Models\BridalPackage::where('is_active', true)->forGender($gender)->count();
    $featuredDrops = \App\Models\Product::where('is_active', true)->forGender($gender)->with(['images', 'category', 'variants'])->latest()->paginate(4);
    return view('about', compact('productCount', 'categoryCount', 'packCount', 'featuredDrops'));
})->name('about');

Route::get('/brand-story', function () {
    $gender = \App\Support\StoreGender::current();
    $productCount = \App\Models\Product::where('is_active', true)->forGender($gender)->count();
    $featuredDrops = \App\Models\Product::where('is_active', true)->forGender($gender)->with(['images', 'category', 'variants'])->latest()->paginate(4);
    return view('brand-story', compact('productCount', 'featuredDrops'));
})->name('brand-story');
Route::get('/contact', function () { return view('contact'); })->name('contact');
Route::get('/policies', function () { return view('policies'); })->name('policies');
Route::post('/contact', [CatalogController::class, 'submitContact'])->name('contact.submit');

// Session-based Shopping Bag (Cart) Routes
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// Checkout Routes (Cart preview allowed for all; order placement requires login)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/giftwrap', [CheckoutController::class, 'updateGiftWrap'])->name('checkout.giftwrap');
Route::post('/checkout/coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.coupon');
Route::post('/checkout/coupon/remove', [CheckoutController::class, 'removeCoupon'])->name('checkout.coupon.remove');
Route::post('/checkout/check-pincode', [CheckoutController::class, 'checkPincode'])->name('checkout.check-pincode');

Route::middleware('auth')->group(function () {
    Route::post('/checkout/place', [CheckoutController::class, 'placeOrder'])->name('checkout.place');
    Route::post('/checkout/payment-verify', [CheckoutController::class, 'verifyPayment'])->name('checkout.payment-verify');
    Route::get('/checkout/cashfree/callback', [CheckoutController::class, 'cashfreeCallback'])->name('checkout.cashfree-callback');
});

Route::get('/confirmation', [CheckoutController::class, 'confirmation'])->name('confirmation');
Route::get('/tracking', [CheckoutController::class, 'track'])->name('tracking');

/*
|--------------------------------------------------------------------------
| Auth Fallback
|--------------------------------------------------------------------------
*/
Route::get('login', function () {
    return redirect()->route('customer.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| Customer Authentication & Panel Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('auth/google', [\App\Http\Controllers\Customer\AuthController::class, 'redirectToGoogle'])->name('customer.google.redirect');
    Route::get('auth/google/callback', [\App\Http\Controllers\Customer\AuthController::class, 'handleGoogleCallback'])->name('customer.google.callback');
});

Route::prefix('customer')->name('customer.')->group(function () {
    // Guest routes
    Route::middleware('guest')->group(function () {
        Route::get('login', [\App\Http\Controllers\Customer\AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [\App\Http\Controllers\Customer\AuthController::class, 'login'])->name('login.submit');
        Route::get('register', [\App\Http\Controllers\Customer\AuthController::class, 'showRegisterForm'])->name('register');
        Route::post('register', [\App\Http\Controllers\Customer\AuthController::class, 'register'])->name('register.submit');
        Route::get('forgot-password', [\App\Http\Controllers\Customer\AuthController::class, 'showForgotPasswordForm'])->name('password.request');
        Route::post('forgot-password', [\App\Http\Controllers\Customer\AuthController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('reset-password', [\App\Http\Controllers\Customer\AuthController::class, 'showResetPasswordForm'])->name('password.reset');
        Route::post('reset-password', [\App\Http\Controllers\Customer\AuthController::class, 'resetPassword'])->name('password.update');
    });

    // Authenticated customer routes
    Route::middleware('auth')->group(function () {
        Route::post('logout', [\App\Http\Controllers\Customer\AuthController::class, 'logout'])->name('logout');
        
        Route::get('dashboard', [\App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('dashboard');
        
        Route::get('profile', [\App\Http\Controllers\Customer\DashboardController::class, 'profile'])->name('profile');
        Route::post('profile/update', [\App\Http\Controllers\Customer\DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('profile/password', [\App\Http\Controllers\Customer\DashboardController::class, 'updatePassword'])->name('profile.password');
        
        Route::get('addresses', [\App\Http\Controllers\Customer\DashboardController::class, 'addresses'])->name('addresses');
        Route::post('addresses', [\App\Http\Controllers\Customer\DashboardController::class, 'storeAddress'])->name('addresses.store');
        Route::put('addresses/{address}', [\App\Http\Controllers\Customer\DashboardController::class, 'updateAddress'])->name('addresses.update');
        Route::delete('addresses/{address}', [\App\Http\Controllers\Customer\DashboardController::class, 'destroyAddress'])->name('addresses.destroy');
        Route::post('addresses/{address}/default', [\App\Http\Controllers\Customer\DashboardController::class, 'setDefaultAddress'])->name('addresses.default');
        
        Route::get('orders', [\App\Http\Controllers\Customer\DashboardController::class, 'orders'])->name('orders');
        Route::get('orders/{order}', [\App\Http\Controllers\Customer\DashboardController::class, 'showOrder'])->name('orders.show');
        Route::get('orders/{order}/certificate', [\App\Http\Controllers\Customer\DashboardController::class, 'viewCertificate'])->name('orders.certificate');
        
        Route::get('appointments', [\App\Http\Controllers\Customer\DashboardController::class, 'appointments'])->name('appointments');
        Route::post('appointments', [\App\Http\Controllers\Customer\DashboardController::class, 'storeAppointment'])->name('appointments.store');
        
        Route::get('measurements', [\App\Http\Controllers\Customer\DashboardController::class, 'measurements'])->name('measurements');
        Route::post('measurements', [\App\Http\Controllers\Customer\DashboardController::class, 'updateMeasurements'])->name('measurements.update');
    });

    // Guest-accessible wishlist routes
    Route::get('wishlist', [\App\Http\Controllers\Customer\DashboardController::class, 'wishlist'])->name('wishlist');
    Route::post('wishlist/toggle', [\App\Http\Controllers\Customer\DashboardController::class, 'toggleWishlist'])->name('wishlist.toggle');
    Route::delete('wishlist/{id}', [\App\Http\Controllers\Customer\DashboardController::class, 'removeWishlist'])->name('wishlist.remove');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Admin Routes
    Route::middleware('guest')->group(function () {
        Route::get('login', [\App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [\App\Http\Controllers\Admin\AuthController::class, 'login'])->name('login.submit');
    });

    // Authenticated Admin Routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

        Route::get('section/{gender}', function (string $gender) {
            \App\Support\StoreGender::adminSet($gender);
            return back();
        })->whereIn('gender', ['all', 'men', 'women'])->name('section.switch');

        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // Admin Users
        Route::resource('users', \App\Http\Controllers\Admin\AdminUserController::class);

        // Customer Management
        Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class);
        Route::post('customers/{customer}/toggle-status', [\App\Http\Controllers\Admin\CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
        Route::post('customers/{customer}/update-notes', [\App\Http\Controllers\Admin\CustomerController::class, 'updateNotes'])->name('customers.update-notes');
        Route::post('customers/{customer}/adjust-wallet', [\App\Http\Controllers\Admin\CustomerController::class, 'adjustWallet'])->name('customers.adjust-wallet');
        Route::post('customers/{customer}/adjust-points', [\App\Http\Controllers\Admin\CustomerController::class, 'adjustPoints'])->name('customers.adjust-points');

        // Product Categories CRUD
        Route::get('categories', [\App\Http\Controllers\Admin\ProductController::class, 'categoriesIndex'])->name('categories.index');
        Route::post('categories', [\App\Http\Controllers\Admin\ProductController::class, 'categoriesStore'])->name('categories.store');
        Route::put('categories/{category}', [\App\Http\Controllers\Admin\ProductController::class, 'categoriesUpdate'])->name('categories.update');
        Route::delete('categories/{category}', [\App\Http\Controllers\Admin\ProductController::class, 'categoriesDestroy'])->name('categories.destroy');

        // Product Questions CRUD
        Route::post('questions/{question}/answer', [\App\Http\Controllers\Admin\ProductController::class, 'answerQuestion'])->name('questions.answer');
        Route::post('questions/{question}/approve', [\App\Http\Controllers\Admin\ProductController::class, 'approveQuestion'])->name('questions.approve');
        Route::delete('questions/{question}', [\App\Http\Controllers\Admin\ProductController::class, 'destroyQuestion'])->name('questions.destroy');

        // Products Resource CRUD
        Route::delete('product-images/{image}', [\App\Http\Controllers\Admin\ProductController::class, 'destroyImage'])->name('product-images.destroy');
        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);

        // Orders Management
        Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
        Route::get('orders/{order}/invoice', [\App\Http\Controllers\Admin\OrderController::class, 'invoice'])->name('orders.invoice');
        Route::get('orders/{order}/packing-slip', [\App\Http\Controllers\Admin\OrderController::class, 'packingSlip'])->name('orders.packing-slip');
        Route::get('orders/{order}/shipping-label', [\App\Http\Controllers\Admin\OrderController::class, 'shippingLabel'])->name('orders.shipping-label');
        Route::post('orders/{order}/add-note', [\App\Http\Controllers\Admin\OrderController::class, 'addNote'])->name('orders.add-note');
        Route::post('orders/{order}/dispatch-shiprocket', [\App\Http\Controllers\Admin\OrderController::class, 'dispatchShiprocket'])->name('orders.dispatch-shiprocket');

        // Coupons Management
        Route::resource('coupons', \App\Http\Controllers\Admin\CouponController::class);

        // Studio Bookings & Drop Packs
        Route::get('appointments', [\App\Http\Controllers\Admin\BridalController::class, 'appointmentsIndex'])->name('appointments.index');
        Route::post('appointments/{appointment}/confirm', [\App\Http\Controllers\Admin\BridalController::class, 'confirmAppointment'])->name('appointments.confirm');
        Route::post('appointments/{appointment}/reschedule', [\App\Http\Controllers\Admin\BridalController::class, 'rescheduleAppointment'])->name('appointments.reschedule');
        Route::get('drop-packs', [\App\Http\Controllers\Admin\BridalController::class, 'packagesIndex'])->name('drop-packs.index');
        Route::post('drop-packs', [\App\Http\Controllers\Admin\BridalController::class, 'packagesStore'])->name('drop-packs.store');
        Route::put('drop-packs/{package}', [\App\Http\Controllers\Admin\BridalController::class, 'packagesUpdate'])->name('drop-packs.update');
        Route::delete('drop-packs/{package}', [\App\Http\Controllers\Admin\BridalController::class, 'packagesDestroy'])->name('drop-packs.destroy');

        // Custom Drip Design Requests
        Route::get('design-requests', [\App\Http\Controllers\Admin\BridalController::class, 'designsIndex'])->name('designs.index');
        Route::post('design-requests/{design}/quote', [\App\Http\Controllers\Admin\BridalController::class, 'sendQuotation'])->name('designs.quote');

        // Fitting Measurement Sheets Resource
        Route::resource('measurements', \App\Http\Controllers\Admin\MeasurementController::class);

        // Street Lookbook Gallery Module
        Route::get('gallery', [\App\Http\Controllers\Admin\GalleryController::class, 'index'])->name('gallery.index');
        Route::post('gallery', [\App\Http\Controllers\Admin\GalleryController::class, 'store'])->name('gallery.store');
        Route::post('gallery/{gallery}/toggle', [\App\Http\Controllers\Admin\GalleryController::class, 'toggleStatus'])->name('gallery.toggle-status');
        Route::delete('gallery/{gallery}', [\App\Http\Controllers\Admin\GalleryController::class, 'destroy'])->name('gallery.destroy');

        // Contact Inquiries & Support Messages
        Route::get('contact-inquiries', [\App\Http\Controllers\Admin\ContactInquiryController::class, 'index'])->name('contact-inquiries.index');
        Route::post('contact-inquiries/{inquiry}/status', [\App\Http\Controllers\Admin\ContactInquiryController::class, 'updateStatus'])->name('contact-inquiries.update-status');
        Route::delete('contact-inquiries/{inquiry}', [\App\Http\Controllers\Admin\ContactInquiryController::class, 'destroy'])->name('contact-inquiries.destroy');

        // Store Configuration Settings
        Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

        // Hero Slider Banners Management
        Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class);
        Route::post('banners/{banner}/toggle-status', [\App\Http\Controllers\Admin\BannerController::class, 'toggleStatus'])->name('banners.toggle-status');

        // Homepage Video Reels Management
        Route::get('reels', [\App\Http\Controllers\Admin\ReelController::class, 'index'])->name('reels.index');
        Route::post('reels', [\App\Http\Controllers\Admin\ReelController::class, 'store'])->name('reels.store');
        Route::put('reels/{reel}', [\App\Http\Controllers\Admin\ReelController::class, 'update'])->name('reels.update');
        Route::post('reels/{reel}/toggle-status', [\App\Http\Controllers\Admin\ReelController::class, 'toggleStatus'])->name('reels.toggle-status');
        Route::delete('reels/{reel}', [\App\Http\Controllers\Admin\ReelController::class, 'destroy'])->name('reels.destroy');
    });
});
