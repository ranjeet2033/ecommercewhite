<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $brand['name'] . ' — ' . $brand['tagline'] . ' | Gen-Z Streetwear')</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('meta_description', $brand['full_name'] . ' (' . $brand['domain'] . ') — ' . $brand['description'])">
    <meta name="keywords" content="@yield('meta_keywords', $brand['name'] . ', ' . $brand['full_name'] . ', ' . $brand['domain'] . ', ' . $brand['tagline'] . ', streetwear, oversized tees, hoodies, cargos')">
    <meta name="author" content="{{ $brand['name'] }} — {{ $brand['full_name'] }} ({{ $brand['domain'] }})">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="{{ request()->url() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="@yield('title', $brand['name'] . ' — ' . $brand['tagline'])">
    <meta property="og:description" content="@yield('meta_description', $brand['description'])">
    <meta property="og:image" content="@yield('meta_og_image', $brand['logo'])">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ request()->url() }}">
    <meta name="twitter:title" content="@yield('title', $brand['name'] . ' — ' . $brand['tagline'])">
    <meta name="twitter:description" content="@yield('meta_description', $brand['description'])">
    <meta name="twitter:image" content="@yield('meta_og_image', $brand['logo'])">

    <link rel="icon" href="{{ $brand['favicon'] }}">
    <link rel="icon" type="image/svg+xml" href="{{ $brand['favicon'] }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ \App\Support\Brand::faviconRaw() === 'favicon.svg' ? asset('favicon.ico') : $brand['favicon'] }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#0b0f19">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ file_exists(public_path('style.css')) ? filemtime(public_path('style.css')) : time() }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ file_exists(public_path('css/style.css')) ? filemtime(public_path('css/style.css')) : time() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --brand-primary: {{ $brand['primary_color'] }};
            --brand-accent: {{ $brand['accent_color'] }};
            --gold: {{ $brand['accent_color'] }};
            --maroon-bright: {{ $brand['primary_color'] }};
        }
        .border-gold { border: 1px solid var(--gold) !important; }
        .text-gold { color: var(--gold) !important; }
        .brand-logo-img { mix-blend-mode: normal !important; border-radius: 6px; }

        /* Mobile Navigation Vertical Alignment */
        @media (max-width: 991.98px) {
            .nav-ranisahab-menu {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 0.35rem !important;
                padding: 1.2rem 1rem 1.2rem 1.5rem !important;
            }
            .nav-ranisahab-menu .nav-item {
                width: 100% !important;
                max-width: 280px !important;
                text-align: left !important;
            }
            .nav-ranisahab-menu .nav-item:not(:last-child)::after,
            .nav-ranisahab-menu .nav-item::after {
                display: none !important;
            }
            .nav-ranisahab-menu .nav-link {
                font-size: 0.78rem !important;
                padding: 0.65rem 1rem !important;
                letter-spacing: 0.12em !important;
                text-align: left !important;
                display: flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                border-radius: 8px !important;
                color: #0b0f19 !important;
                background: #f8fafc !important;
                border: 1px solid #e2e8f0 !important;
                width: 100% !important;
            }
            .nav-ranisahab-menu .nav-link.active {
                background: #0b0f19 !important;
                border-color: #0b0f19 !important;
                color: #ffffff !important;
                box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14) !important;
            }
            .nav-ranisahab-menu .nav-link i {
                color: #2563eb !important;
                font-size: 0.9rem !important;
                width: 24px !important;
                text-align: center !important;
                margin-right: 0.8rem !important;
                display: inline-block !important;
            }
            .nav-ranisahab-menu .nav-link.active i {
                color: #38bdf8 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

@php
  $storePhone = \App\Support\Brand::phone();
  $storeEmail = \App\Support\Brand::email();
  $storeWhatsapp = \App\Support\Brand::whatsapp();
  $storeAddress = \App\Support\Brand::address();
  $instagramUrl = \App\Support\Brand::social('instagram', 'https://instagram.com/jycollection.in');
  $facebookUrl = \App\Support\Brand::social('facebook', 'https://facebook.com/jycollection.in');
  $youtubeUrl = \App\Support\Brand::social('youtube', 'https://youtube.com/@jycollection');
  $pinterestUrl = \App\Support\Brand::social('pinterest', 'https://pinterest.com/jycollection');
  $freeShipLimit = (float)\App\Models\Setting::getVal('shipping_rate_limit', 1999);
  $activeGender = $currentGender ?? \App\Support\StoreGender::current();
  $navCategories = \App\Models\Category::where('is_active', true)->forGender($activeGender)->orderBy('id', 'asc')->get();
@endphp

<!-- Top Announcement Bar -->
<div class="top-strip">
  <div class="container">
    <i class="fa-solid fa-bolt me-2"></i> FREE EXPRESS SHIPPING ABOVE {{ $brand['currency'] }}{{ number_format($freeShipLimit, 0) }} &nbsp;✦&nbsp; {{ \App\Support\Brand::announcement($activeGender) }}
  </div>
</div>

<!-- Header / Main Brand Area -->
<header class="navbar-ranisahab">
  <div class="container header-three-col flex-nowrap align-items-center">
    
    <!-- Left: Mobile Toggle & Desktop Search Bar -->
    <div class="header-col-left">
      <!-- Desktop Search Bar -->
      <form action="{{ route('search') }}" method="GET" class="header-search-bar d-none d-lg-block m-0">
        <input type="text" name="q" placeholder="Search {{ $activeGender === 'women' ? 'baby tees, cargos, hoodies...' : 'oversized tees, shirts, hoodies...' }}" value="{{ request('q') }}" required>
        <button type="submit" aria-label="Search" style="background:none; border:none; padding:0; width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center; color:#0b0f19; position:absolute; right:6px; top:50%; transform:translateY(-50%); z-index:10;"><i class="fa-solid fa-magnifying-glass"></i></button>
      </form>
      <!-- Mobile Menu Toggle Button -->
      <button class="mobile-nav-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fa-solid fa-bars-staggered"></i>
        <span class="d-none d-sm-inline">MENU</span>
      </button>
    </div>

    <!-- Center: Brand Logo -->
    <div class="header-col-center">
      <a href="{{ route('home') }}" class="jyc-header-brand" aria-label="{{ $brand['full_name'] }} Home">
        <span class="jyc-header-title">{{ $brand['name'] }}</span>
      </a>
    </div>

    <!-- Right: Nav Actions & Mobile Search/Cart -->
    <div class="header-col-right">
      <div class="nav-actions d-flex align-items-center">
        <!-- Search Trigger for Mobile/Tablet -->
        <button class="mobile-search-btn d-lg-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSearchBar" aria-expanded="false" style="background:none; border:none; color:#0b0f19; font-size:1.05rem; padding:0;">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        @if(auth()->check())
          <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('customer.dashboard') }}" class="action-icon ms-2 ms-lg-3"><i class="fa-regular fa-user"></i><span class="d-none d-lg-inline-flex ms-1">ACCOUNT</span></a>
        @else
          <a href="{{ route('customer.login') }}" class="action-icon ms-2 ms-lg-3"><i class="fa-regular fa-user"></i><span class="d-none d-lg-inline-flex ms-1">ACCOUNT</span></a>
        @endif
        
        @php
          $wishlistCount = auth()->check() && auth()->user()->customer 
            ? \App\Models\Wishlist::where('customer_id', auth()->user()->customer->id)->count() 
            : count(session('wishlist', []));
        @endphp
        <a href="{{ route('customer.wishlist') }}" class="action-icon ms-2 ms-lg-3">
          <span class="position-relative d-inline-block">
            <i class="fa-regular fa-heart"></i>
            <span class="badge-cart" id="headerWishlistCount">{{ $wishlistCount }}</span>
          </span>
          <span class="d-none d-lg-inline-flex ms-1">SAVED</span>
        </a>
        
        <a href="{{ route('checkout') }}" class="action-icon ms-2 ms-lg-3">
          <span class="position-relative d-inline-block">
            <i class="fa-solid fa-bag-shopping"></i>
            <span class="badge-cart" id="headerCartCount">{{ collect(session('cart', []))->sum('quantity') }}</span>
          </span>
          <span class="d-none d-lg-inline-flex ms-1">BAG</span>
        </a>
      </div>
    </div>

  </div>

  <!-- Women / Men Segmented Switcher Pill (Desktop & Mobile) -->
  <div class="jyc-gender-switch-bar">
    <div class="container d-flex justify-content-center">
      <div class="jyc-gender-switch-track" role="tablist" aria-label="Store Section">
        <a href="{{ route('gender.switch', 'women') }}" class="jyc-gender-pill {{ $activeGender === 'women' ? 'active' : '' }}" role="tab" aria-selected="{{ $activeGender === 'women' ? 'true' : 'false' }}">Women</a>
        <a href="{{ route('gender.switch', 'men') }}" class="jyc-gender-pill {{ $activeGender === 'men' ? 'active' : '' }}" role="tab" aria-selected="{{ $activeGender === 'men' ? 'true' : 'false' }}">Men</a>
      </div>
    </div>
  </div>

  <!-- Expandable Mobile Search Bar -->
  <div class="collapse d-lg-none" id="mobileSearchBar">
    <div class="container py-2 px-3">
      <form action="{{ route('search') }}" method="GET" class="mobile-search-box">
        <input type="text" name="q" class="form-control" style="background:#f3f5f8 !important; color:#0b0f19 !important; border-color:#cbd5e1 !important;" placeholder="Search {{ $activeGender === 'women' ? 'baby tees, cargos, hoodies...' : 'tees, shirts, hoodies...' }}" value="{{ request('q') }}" required>
        <button class="btn btn-dark btn-sm" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
      </form>
    </div>
  </div>

  <!-- Primary Navigation Menu & Collapsible Mobile Drawer -->
  <nav class="navbar navbar-expand-lg navbar-light nav-menu-bar-container py-0">
    <div class="container px-md-0">
      <div class="collapse navbar-collapse justify-content-center" id="navMain">
        <ul class="navbar-nav nav-ranisahab-menu text-center py-2 py-lg-0">
          {{-- Mobile Menu Account Welcome Card --}}
          @if(auth()->check())
            <li class="nav-item d-lg-none w-100 py-2 px-3 mb-2" style="background: #f3f5f8; border-radius: 8px; border: 1px solid #cbd5e1;">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="fw-bold" style="font-size: 0.78rem; color: #0b0f19;"><i class="fa-solid fa-bolt text-primary me-2"></i>YO, {{ strtoupper(auth()->user()->first_name ?? auth()->user()->name) }}!</span>
                    <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('customer.dashboard') }}" class="btn btn-sm py-1 px-3" style="background:#0b0f19; color:#ffffff; font-family:var(--font-label); font-weight:700; font-size: 0.62rem; letter-spacing:0.05em; border-radius:4px;">DASHBOARD</a>
                </div>
            </li>
          @else
            <li class="nav-item d-lg-none w-100 py-2 px-3 mb-2" style="background: #f3f5f8; border-radius: 8px; border: 1px solid #cbd5e1;">
                <div class="d-flex align-items-center justify-content-between">
                    <span style="font-size: 0.72rem; color:#475569; font-weight:600;">Welcome to JYC</span>
                    <a href="{{ route('customer.login') }}" class="btn btn-sm py-1 px-3" style="background:#0b0f19; color:#ffffff; font-family:var(--font-label); font-weight:700; font-size: 0.62rem; letter-spacing:0.05em; border-radius:4px;">SIGN IN / JOIN</a>
                </div>
            </li>
          @endif

          <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="fa-solid fa-house me-2 d-lg-none"></i>HOME</a></li>
          
          {{-- Wishlist for mobile --}}
          <li class="nav-item d-lg-none">
            <a class="nav-link {{ request()->routeIs('customer.wishlist') ? 'active' : '' }} d-flex align-items-center justify-content-between" href="{{ route('customer.wishlist') }}">
              <span><i class="fa-solid fa-heart me-2 d-lg-none"></i>SAVED ITEMS</span>
              <span class="badge-cart mobile-wishlist-badge">{{ $wishlistCount }}</span>
            </a>
          </li>
          
          {{-- Dynamic Category Menu Links scoped to active store gender --}}
          @foreach($navCategories as $cat)
            @php
              $categoryUrl = $cat->url;
              $isActive = request()->url() === $categoryUrl || request()->is('category/' . $cat->slug);

              $icon = 'fa-tag';
              if (\Illuminate\Support\Str::contains($cat->slug, 'tee')) $icon = 'fa-shirt';
              elseif (\Illuminate\Support\Str::contains($cat->slug, ['shirt', 'top'])) $icon = 'fa-vest-patches';
              elseif (\Illuminate\Support\Str::contains($cat->slug, 'hood')) $icon = 'fa-bolt';
              elseif (\Illuminate\Support\Str::contains($cat->slug, 'cargo')) $icon = 'fa-layer-group';
            @endphp
            <li class="nav-item">
              <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ $categoryUrl }}">
                <i class="fa-solid {{ $icon }} me-2 d-lg-none"></i>{{ strtoupper($cat->name) }}
              </a>
            </li>
          @endforeach

          <li class="nav-item"><a class="nav-link {{ request()->routeIs('drop-packs') ? 'active' : '' }}" href="{{ route('drop-packs') }}"><i class="fa-solid fa-box-open me-2 d-lg-none"></i>DROP PACKS</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}"><i class="fa-solid fa-images me-2 d-lg-none"></i>LOOKBOOK</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}"><i class="fa-solid fa-circle-info me-2 d-lg-none"></i>ABOUT</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('brand-story') ? 'active' : '' }}" href="{{ route('brand-story') }}"><i class="fa-solid fa-book-open me-2 d-lg-none"></i>STORY</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}"><i class="fa-solid fa-envelope me-2 d-lg-none"></i>CONTACT</a></li>
        </ul>
        
        <!-- Mobile Quick Contact Strip inside collapsed menu -->
        <div class="mobile-menu-footer d-lg-none mt-3 pt-3 border-top border-warning border-opacity-25 text-center">
          <div class="d-flex justify-content-center gap-3 mb-2">
            <a href="tel:{{ str_replace(' ', '', $storePhone) }}" class="btn btn-outline-gold btn-sm"><i class="fa-solid fa-phone me-1"></i>CALL US</a>
            <a href="https://wa.me/{{ $storeWhatsapp }}" target="_blank" class="btn btn-whatsapp btn-sm"><i class="fa-brands fa-whatsapp me-1"></i>WHATSAPP</a>
          </div>
          <p class="small text-muted mb-0" style="font-size:0.68rem;">PAN-INDIA EXPRESS DELIVERY &amp; 100% HEAVYWEIGHT GUARANTEE</p>
        </div>
      </div>
    </div>
  </nav>
</header>

<main>
    @yield('content')
</main>

<!-- Black Features Bar -->
<div class="black-features-bar">
  <div class="container">
    <div class="row g-4 text-center text-md-start">
      <div class="col-6 col-md-3">
        <div class="feature-pill-item justify-content-center justify-content-md-start">
          <i class="fa-solid fa-layer-group"></i>
          <div>
            <h6>240+ GSM COTTON</h6>
            <p>Heavyweight &amp; Pre-Shrunk</p>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="feature-pill-item justify-content-center justify-content-md-start">
          <i class="fa-solid fa-bolt"></i>
          <div>
            <h6>LIMITED GEN-Z DROPS</h6>
            <p>Fresh Streetwear Weekly</p>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="feature-pill-item justify-content-center justify-content-md-start">
          <i class="fa-solid fa-headset"></i>
          <div>
            <h6>24/7 DROP SUPPORT</h6>
            <p>Fast WhatsApp Assistance</p>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="feature-pill-item justify-content-center justify-content-md-start">
          <i class="fa-solid fa-truck-fast"></i>
          <div>
            <h6>EXPRESS DISPATCH</h6>
            <p>3-5 Days Pan-India Delivery</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="footer-ranisahab">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="mb-3">
          <a href="{{ route('home') }}">
            <img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }} Logo" class="brand-logo-img logo-lg mb-2" style="max-height: 68px; margin: 0;" onerror="this.src='{{ asset('images/logo.svg') }}'">
          </a>
        </div>
        <p class="small text-muted mb-3" style="line-height:1.6;">{{ $brand['name'] }} ({{ $brand['full_name'] }} • <a href="https://{{ $brand['domain'] }}" class="text-gold text-decoration-none">{{ $brand['domain'] }}</a>) — {{ $brand['description'] }} {{ $brand['tagline'] }}.</p>
        <div class="d-flex gap-2 mb-3">
          <a href="{{ $instagramUrl }}" target="_blank" rel="noopener" class="social-icon-btn"><i class="fa-brands fa-instagram"></i></a>
          <a href="{{ $facebookUrl }}" target="_blank" rel="noopener" class="social-icon-btn"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener" class="social-icon-btn"><i class="fa-brands fa-youtube"></i></a>
          <a href="{{ $pinterestUrl }}" target="_blank" rel="noopener" class="social-icon-btn"><i class="fa-brands fa-pinterest-p"></i></a>
        </div>
      </div>

      <div class="col-12 col-md-4 col-lg-2 footer-acc-col">
        <button class="footer-acc-trigger d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#footerShopDrops" aria-expanded="false">
          <span>SHOP {{ strtoupper($activeGender) }} DROPS</span><i class="fa-solid fa-plus"></i>
        </button>
        <h6 class="d-none d-md-block">SHOP {{ strtoupper($activeGender) }} DROPS</h6>
        <ul id="footerShopDrops" class="collapse d-md-grid list-unstyled gap-2 mb-0 footer-acc-body">
          <li><a href="{{ route('home') }}">Home</a></li>
          @foreach($navCategories as $fCat)
            <li><a href="{{ $fCat->url }}">{{ $fCat->name }}</a></li>
          @endforeach
          <li><a href="{{ route('drop-packs') }}">Drop Packs</a></li>
          <li><a href="{{ route('shop') }}">Shop All {{ ucfirst($activeGender) }}</a></li>
          <li><a href="{{ route('gallery') }}">Lookbook</a></li>
          <li><a href="{{ route('about') }}">About Us</a></li>
          <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
      </div>

      <div class="col-12 col-md-4 col-lg-3 footer-acc-col">
        <button class="footer-acc-trigger d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#footerCare" aria-expanded="false">
          <span>CUSTOMER CARE</span><i class="fa-solid fa-plus"></i>
        </button>
        <h6 class="d-none d-md-block">CUSTOMER CARE</h6>
        <ul id="footerCare" class="collapse d-md-grid list-unstyled gap-2 mb-0 footer-acc-body">
          <li><a href="{{ route('tracking') }}">Track Your Order</a></li>
          <li><a href="{{ route('policies') . '#shipping' }}">Shipping &amp; Delivery</a></li>
          <li><a href="{{ route('policies') . '#returns' }}">Returns &amp; Size Exchanges</a></li>
          <li><a href="{{ route('policies') . '#terms' }}">Terms &amp; Conditions</a></li>
          <li><a href="{{ route('policies') . '#privacy' }}">Privacy Policy</a></li>
          <li><a href="{{ route('policies') . '#faq' }}">FAQ's</a></li>
        </ul>
      </div>

      <div class="col-12 col-md-4 col-lg-3 footer-acc-col">
        <button class="footer-acc-trigger d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#footerContact" aria-expanded="false">
          <span>HIT US UP</span><i class="fa-solid fa-plus"></i>
        </button>
        <h6 class="d-none d-md-block">HIT US UP</h6>
        <div id="footerContact" class="collapse d-md-block footer-acc-body">
          <ul class="list-unstyled d-grid gap-2 small text-muted mb-3">
            <li><i class="fa-solid fa-phone text-gold me-2"></i>{{ $storePhone }}</li>
            <li><i class="fa-solid fa-envelope text-gold me-2"></i>{{ $storeEmail }}</li>
            <li><i class="fa-solid fa-location-dot text-gold me-2"></i>{{ $storeAddress }}</li>
          </ul>
          <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $storeWhatsapp) }}?text={{ urlencode('Hello ' . $brand['name'] . ' Team, I have an inquiry.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp"><i class="fa-brands fa-whatsapp me-1 fs-6"></i>Chat on WhatsApp</a>
        </div>
      </div>
    </div>

    <div class="footer-bottom-line d-flex flex-wrap justify-content-between align-items-center">
      <span>© {{ date('Y') }} {{ $brand['name'] }} ({{ $brand['full_name'] }} • {{ $brand['domain'] }}). All Rights Reserved.</span>
      <span>{{ $brand['tagline'] }} ⚡</span>
    </div>
  </div>
</footer>

<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999; pointer-events: none;">
  <div id="luxuryToast" class="toast align-items-center text-white bg-dark border-gold border-opacity-50" role="alert" aria-live="assertive" aria-atomic="true" style="pointer-events: auto;">
    <div class="d-flex">
      <div class="toast-body">
        <i class="fa-solid fa-bolt text-gold me-2"></i> <span id="toastMessage">Item added to bag!</span>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function showToast(message) {
    const toastEl = document.getElementById('luxuryToast');
    const toastMsg = document.getElementById('toastMessage');
    if (toastEl && toastMsg) {
      toastMsg.innerHTML = '<i class="fa-solid fa-bolt text-gold me-2"></i>' + message;
      const toast = new bootstrap.Toast(toastEl, { delay: 3500 });
      toast.show();
    }
  }

  // Global AJAX handler for Add to Cart / Shopping Bag
  function addToBag(productId, qty = 1, size = 'L', color = 'Black') {
    fetch("{{ route('cart.add') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        "Accept": "application/json"
      },
      body: JSON.stringify({
        product_id: productId,
        quantity: qty,
        size: size,
        color: color
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        showToast(data.message || 'Item added to your bag!');
        const headerCartCount = document.getElementById('headerCartCount');
        if (headerCartCount) {
          headerCartCount.textContent = data.cart_count;
        }
        const cartBadges = document.querySelectorAll('.header-cart-badge, .cart-count-badge, .badge-cart');
        cartBadges.forEach(badge => {
          if (badge.id !== 'headerWishlistCount' && !badge.classList.contains('mobile-wishlist-badge')) {
            badge.textContent = data.cart_count;
          }
        });
      } else {
        showToast(data.message || 'Failed to add item to shopping bag.');
      }
    })
    .catch(err => {
      console.error('Error adding to bag:', err);
      showToast('An error occurred while adding to bag.');
    });
  }

  // Global AJAX handler for Toggle Wishlist
  function toggleWishlist(productId, btnElement) {
    fetch("{{ route('customer.wishlist.toggle') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        "Accept": "application/json"
      },
      body: JSON.stringify({
        product_id: productId
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        showToast(data.message);
        
        const wishlistBadges = document.querySelectorAll('#headerWishlistCount, .mobile-wishlist-badge');
        wishlistBadges.forEach(badge => {
          if (typeof data.wishlist_count !== 'undefined') {
            badge.textContent = data.wishlist_count;
          }
        });

        if (btnElement) {
          const icon = btnElement.querySelector('i');
          if (icon) {
            if (data.action === 'added') {
              icon.classList.remove('fa-regular');
              icon.classList.add('fa-solid', 'text-gold');
            } else {
              icon.classList.remove('fa-solid', 'text-gold');
              icon.classList.add('fa-regular');
            }
          }
        }
      } else {
        showToast(data.message || 'Failed to update saved items.');
      }
    })
    .catch(err => {
      console.error('Error toggling wishlist:', err);
      showToast('An error occurred while updating saved items.');
    });
  }

  // Set CSRF Token header globally for AJAX
  window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  var csrfToken = window.csrfToken;

  // Reusable Infinite Scroll Pagination Engine for Storefront Grids
  window.initJycScrollPagination = function(opts) {
    const grid = document.getElementById(opts.gridId);
    const sentinel = document.getElementById(opts.sentinelId || 'infiniteScrollSentinel');
    const loader = document.getElementById(opts.loaderId || 'infiniteLoader');
    if (!grid || !sentinel || !opts.hasMore) return { loadMore: function(){}, hasMore: function(){ return false; } };

    let currentPage = opts.initialPage || 1;
    let hasMorePages = Boolean(opts.hasMore);
    let isLoading = false;
    const endText = opts.endText || "YOU'VE VIEWED ALL DROPS";

    function loadNext() {
      if (isLoading || !hasMorePages) return;
      isLoading = true;
      if (loader) loader.classList.remove('d-none');

      currentPage++;
      const url = typeof opts.buildUrl === 'function' ? opts.buildUrl(currentPage) : opts.baseUrl;

      fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
        .then(res => res.json())
        .then(data => {
          if (data.html && data.html.trim() !== '') {
            grid.insertAdjacentHTML('beforeend', data.html);
            if (typeof opts.onAppended === 'function') opts.onAppended(grid);
          }
          hasMorePages = Boolean(data.has_more);
          isLoading = false;
          if (loader) loader.classList.add('d-none');
          if (!hasMorePages && sentinel) {
            sentinel.innerHTML = '<p class="small font-label fw-bold text-secondary m-0" style="letter-spacing: 0.1em;">' + endText + '</p>';
          }
        })
        .catch(() => {
          isLoading = false;
          if (loader) loader.classList.add('d-none');
        });
    }

    function checkVisibility() {
      if (isLoading || !hasMorePages) return;
      const rect = sentinel.getBoundingClientRect();
      if (rect.top <= window.innerHeight + 350) loadNext();
    }

    if ('IntersectionObserver' in window) {
      const obs = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting && !isLoading && hasMorePages) loadNext();
      }, { rootMargin: '350px 0px 350px 0px', threshold: 0 });
      obs.observe(sentinel);
    }
    window.addEventListener('scroll', checkVisibility, { passive: true });
    window.addEventListener('touchmove', checkVisibility, { passive: true });

    return { loadMore: loadNext, hasMore: function() { return hasMorePages; } };
  };
</script>

<!-- Floating WhatsApp CTA -->
@if(\App\Support\Brand::whatsappEnabled())
<a href="https://wa.me/{{ $storeWhatsapp }}?text={{ rawurlencode('Hi ' . ($brand['name'] ?? 'Store') . ', I have an enquiry about your collection.') }}" target="_blank" class="whatsapp-float-btn" aria-label="Chat on WhatsApp">
  <i class="fa-brands fa-whatsapp"></i>
  <span class="whatsapp-tooltip">HIT US UP</span>
</a>
@endif

@stack('scripts')
</body>
</html>
