@extends('layouts.app')

@section('title', $product->meta_title ?: ($product->name . ' — ' . $brand['name']))
@section('meta_description', $product->meta_description ?: strip_tags(str_replace('"', "'", $product->description ?: 'Shop ' . $product->name . ' engineered in 240+ GSM heavyweight cotton with boxy streetwear proportions.')))
@section('meta_keywords', $product->meta_keywords ?: ($product->name . ', ' . ($product->category->name ?? 'streetwear') . ', ' . strtolower($brand['name']) . ', ' . $brand['domain']))
@section('meta_og_image', $product->images && $product->images->isNotEmpty() ? asset($product->images->first()->file_path) : $brand['logo'])

@section('content')
@php
  $fallbackImg = 'images/cat_tees.jpg';
  if ($product->category && $product->category->slug === 'shirts') {
      $fallbackImg = 'images/cat_shirts.svg';
  } elseif ($product->category && $product->category->slug === 'hoodies') {
      $fallbackImg = 'images/cat_hoodies.svg';
  } elseif ($product->category && $product->category->slug === 'cargos') {
      $fallbackImg = 'images/cat_cargos.svg';
  }

  $mainProductImg = ($product->images && $product->images->isNotEmpty())
      ? asset($product->images->first()->file_path)
      : asset($fallbackImg);

  $colors = $product->variants && $product->variants->isNotEmpty()
      ? $product->variants->pluck('color')->filter(fn($c) => !empty($c) && strtolower($c) !== 'default')->unique()
      : collect();

  $sizes = $product->variants && $product->variants->isNotEmpty()
      ? $product->variants->pluck('size')->filter(fn($s) => !empty($s) && strtolower($s) !== 'default')->unique()->values()
      : collect();

  $defaultSize = $sizes->isNotEmpty() ? $sizes->first() : 'L';
  $defaultColor = $colors->isNotEmpty() ? $colors->first() : 'Black';

  // Build 3D Depth Corridor strictly from THIS product's own multiple images
  $angleLabels = [
      ['look' => 'VIEW 01', 'sub' => 'FRONT VIEW'],
      ['look' => 'VIEW 02', 'sub' => 'FABRIC & DETAIL'],
      ['look' => 'VIEW 03', 'sub' => 'FIT ANGLE'],
      ['look' => 'VIEW 04', 'sub' => 'STUDIO VIEW'],
      ['look' => 'VIEW 05', 'sub' => 'BACK / DRAPE'],
      ['look' => 'VIEW 06', 'sub' => 'CLOSE-UP'],
  ];

  $looks = collect();
  if ($product->images && $product->images->isNotEmpty()) {
      foreach ($product->images->take(6) as $imgIdx => $pImg) {
          $meta = $angleLabels[$imgIdx % count($angleLabels)];
          $looks->push([
              'id' => $product->id,
              'look_label' => $meta['look'],
              'sub_label' => $meta['sub'],
              'name' => $product->name,
              'category' => $product->category->name ?? 'Streetwear',
              'price' => $product->price,
              'img' => asset($pImg->file_path),
              'url' => '#product-buy-details',
              'size' => $defaultSize,
              'color' => $defaultColor,
          ]);
      }
  } else {
      $looks->push([
          'id' => $product->id,
          'look_label' => 'VIEW 01',
          'sub_label' => 'FRONT VIEW',
          'name' => $product->name,
          'category' => $product->category->name ?? 'Streetwear',
          'price' => $product->price,
          'img' => $mainProductImg,
          'url' => '#product-buy-details',
          'size' => $defaultSize,
          'color' => $defaultColor,
      ]);
  }
@endphp

<div class="jyc-pdp-page">

  {{-- COMPLETE PRODUCT DETAILS WITH 3D SCROLL MULTI-IMAGE GALLERY --}}
  <section id="product-buy-details" class="jyc-pdp-studio-main py-4 py-md-5">
    <div class="container">

      <!-- Breadcrumbs -->
      <nav aria-label="breadcrumb" class="mb-4 small">
        <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
          <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-secondary"><i class="fa-solid fa-house me-1"></i>Home</a></li>
          @if($product->category)
            <li class="breadcrumb-item"><a href="{{ $product->category->url }}" class="text-decoration-none text-secondary text-capitalize">{{ $product->category->name }}</a></li>
          @endif
          <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">{{ $product->name }}</li>
        </ol>
      </nav>

      <div class="row g-4 g-lg-5">
        <!-- Left Column: Side Vertical Thumbnails + Interactive 3D Multi-Image Gallery -->
        <div class="col-lg-6">
          <div class="position-sticky" style="top: 90px;">
            <div class="jyc-pdp-gallery-row">
              <!-- 3D Depth Stage -->
              <div class="jyc-pdp-3d-box flex-grow-1" id="jyc3dWrap" data-total-looks="{{ $looks->count() }}">
                <div class="jyc-pdp-3d-stage" id="jyc3dStage">
                  <div class="jyc-pdp-3d-hud-top">
                    <span class="badge bg-dark text-white font-label px-2 py-1" id="jyc3dLookTitle" style="font-size: 0.64rem; letter-spacing: 0.1em;">
                      <i class="fa-solid fa-cube text-info me-1"></i> {{ $looks->first()['look_label'] }} • {{ $looks->first()['sub_label'] }}
                    </span>
                    <span class="text-secondary font-label fw-semibold" id="jyc3dScrollText" style="font-size: 0.65rem; letter-spacing: 0.08em;">
                      01 / {{ str_pad($looks->count(), 2, '0', STR_PAD_LEFT) }} • SCROLL FOR 3D
                    </span>
                  </div>

                  <div class="jyc-3d-cards-layer" id="jyc3dLayer">
                    @foreach($looks as $i => $lk)
                      <div class="jyc-pdp-3d-item" data-index="{{ $i }}" data-img="{{ $lk['img'] }}" data-look="{{ $lk['look_label'] }}" data-sub="{{ $lk['sub_label'] }}">
                        <img src="{{ $lk['img'] }}" alt="{{ $lk['name'] }} — {{ $lk['sub_label'] }}">
                      </div>
                    @endforeach
                  </div>

                  <div class="jyc-pdp-3d-hud-bottom">
                    <div class="d-flex align-items-center gap-2">
                      <button type="button" class="jyc-3d-step-btn" id="jyc3dPrevBtn" aria-label="Previous Image"><i class="fa-solid fa-chevron-left"></i></button>
                      <button type="button" class="jyc-3d-step-btn" id="jyc3dNextBtn" aria-label="Next Image"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                    <button class="btn btn-dark btn-sm font-label opacity-90" style="font-size: 0.68rem;" type="button" onclick="openImageZoom(event)">
                      <i class="fa-solid fa-magnifying-glass-plus me-1"></i> ZOOM
                    </button>
                  </div>
                </div>
                <img id="mainProductImg" src="{{ $mainProductImg }}" alt="{{ $product->name }}" class="d-none">
              </div>

              <!-- Vertical Side Thumbnail Rail on Right Side of 3D Stage (Scroll or Click to Drive 3D Stage) -->
              <div class="jyc-pdp-thumb-rail" id="pdpThumbStrip">
                @foreach($looks as $i => $lk)
                  @php
                    $shortLabels = ['Front', 'Fabric', 'Fit', 'Detail', 'Back', 'Zoom'];
                    $shortLabel = $shortLabels[$i % count($shortLabels)];
                  @endphp
                  <div class="thumb-box jyc-3d-thumb rounded overflow-hidden position-relative {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}" style="border: 2px solid {{ $i === 0 ? '#0b0f19' : '#e2e8f0' }};">
                    <img src="{{ $lk['img'] }}" alt="{{ $shortLabel }}" class="w-100 h-100" style="object-fit: cover; object-position: top center;">
                    <span class="badge bg-dark text-white font-label position-absolute bottom-0 start-0 w-100 rounded-0" style="font-size: 0.52rem; opacity:0.88;">{{ $shortLabel }}</span>
                  </div>
                @endforeach
              </div>
            </div>

            <p class="d-none d-lg-block text-center text-secondary small mb-0 mt-2" style="font-size: 0.7rem;">
              <i class="fa-solid fa-computer-mouse text-primary me-1"></i> Scroll or click side thumbnails to glide through angles in 3D
            </p>
          </div>
        </div>

        <!-- Right Column: Streetwear Product Details -->
        <div class="col-lg-6 jyc-pdp-info-col">
          <div class="mb-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <span class="jyc-pdp-brand-tag">{{ $product->brand->name ?? (strtoupper($brand['name']) . ' LAB') }}</span>
              @if ($product->is_best_seller)
                <span class="jyc-pdp-badge-pill">BEST SELLER</span>
              @elseif ($product->is_new_arrival)
                <span class="jyc-pdp-badge-pill is-blue">NEW DROP</span>
              @endif
            </div>
            <span class="jyc-pdp-sku-tag">SKU: {{ $product->sku ?: (strtoupper($brand['name']) . '-PRD-' . $product->id) }}</span>
          </div>

          <h1 class="jyc-pdp-title mb-2">{{ $product->name }}</h1>

          @php
            $descData = [];
            if ($product->description && str_starts_with($product->description, '{')) {
                $descData = json_decode($product->description, true) ?: [];
            } else {
                $descData['general_desc'] = $product->description ?: 'Engineered by ' . $brand['name'] . ' for streetwear culture with heavyweight breathable cotton, boxy drop-shoulder drape, and fade-proof bio-wash finish.';
            }
          @endphp

          <!-- Clean Open Pricing & Meta Strip (No bulky nested box) -->
          <div class="jyc-pdp-price-row mb-3">
            <div class="d-flex align-items-baseline gap-2 flex-wrap">
              <span class="jyc-pdp-price-main">₹{{ number_format($product->price, 0) }}</span>
              @if ($product->sale_price && $product->sale_price > $product->price)
                <span class="text-secondary text-decoration-line-through" style="font-size: 0.95rem;">₹{{ number_format($product->sale_price, 0) }}</span>
                <span class="jyc-pdp-save-tag">SAVE {{ round((($product->sale_price - $product->price) / $product->sale_price) * 100) }}%</span>
              @endif
              <span class="text-secondary" style="font-size: 0.76rem;">MRP incl. of all taxes</span>
            </div>
            <div class="jyc-pdp-inline-meta mt-2">
              <span><i class="fa-solid fa-layer-group"></i> 240+ GSM</span>
              <span>&bull;</span>
              <span><i class="fa-solid fa-truck-fast"></i> Free shipping above ₹{{ number_format((float)\App\Models\Setting::getVal('shipping_rate_limit', 1999), 0) }}</span>
              <span>&bull;</span>
              <span class="text-success fw-semibold"><i class="fa-solid fa-circle-check"></i> COD Available</span>
            </div>
          </div>

          <!-- Color Options -->
          @if($colors->isNotEmpty())
          <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="jyc-pdp-field-label m-0">SELECT COLORWAY</label>
              <span class="small text-secondary fw-semibold" style="font-size: 0.74rem;" id="selectedColorDisplay">{{ $colors->first() }}</span>
            </div>
            <div class="jyc-pdp-color-grid" id="coutureColorButtons">
              @foreach($colors as $color)
                @php
                  $hexMap = ['black' => '#111111', 'charcoal' => '#3f3f46', 'white' => '#f8fafc', 'off-white' => '#e4e4e7', 'olive' => '#556b2f', 'sage' => '#84a98c', 'navy' => '#1e3a8a', 'volt' => '#38bdf8', 'beige' => '#d6c7b2', 'rust' => '#c2410c'];
                  $dotHex = $hexMap[strtolower($color)] ?? strtolower($color);
                @endphp
                <button type="button"
                        class="cout-color-btn {{ $loop->first ? 'active' : '' }}"
                        title="{{ ucfirst($color) }}"
                        aria-label="{{ ucfirst($color) }}"
                        style="background-color: {{ $dotHex }};"
                        onclick="selectStreetColor(this, '{{ $color }}'); if(document.getElementById('selectedColorDisplay')) document.getElementById('selectedColorDisplay').textContent='{{ ucfirst($color) }}';">
                </button>
              @endforeach
            </div>
          </div>
          @endif

          <!-- Sizing Options -->
          <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="jyc-pdp-field-label m-0">SELECT FIT SIZE</label>
              <span class="small text-primary fw-semibold" style="font-size: 0.74rem;"><i class="fa-solid fa-ruler-horizontal me-1"></i>Relaxed Oversized Fit</span>
            </div>
            <div class="jyc-pdp-size-grid" id="coutureSizeButtons">
              @if ($sizes->isNotEmpty())
                @foreach($sizes as $sz)
                  <button type="button" class="cout-size-btn {{ $loop->first ? 'active' : '' }}" onclick="selectStreetSize(this, '{{ $sz }}')">
                    {{ $sz }}
                  </button>
                @endforeach
              @else
                @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $sz)
                  <button type="button" class="cout-size-btn {{ $sz === 'L' ? 'active' : '' }}" onclick="selectStreetSize(this, '{{ $sz }}')">
                    {{ $sz }}
                  </button>
                @endforeach
              @endif
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="jyc-pdp-cta-row mb-3">
            <button type="button"
              class="jyc-pdp-btn-bag"
              onclick="addToBag({{ $product->id }})">
              <i class="fa-solid fa-cart-plus"></i> <span>ADD TO BAG</span>
            </button>

            <button type="button"
              class="jyc-pdp-btn-buy"
              onclick="buyNow({{ $product->id }}, this)">
              <i class="fa-solid fa-bolt"></i> <span>BUY NOW</span>
            </button>
          </div>

          <!-- Secondary Actions -->
          <div class="jyc-pdp-secondary-links mb-3">
            <button type="button" class="jyc-pdp-text-link" onclick="toggleWishlist({{ $product->id }}, this)">
              <i class="@if(Auth::check() ? \App\Models\Wishlist::where('customer_id', auth()->user()->customer->id ?? 0)->where('product_id', $product->id)->exists() : in_array($product->id, session('wishlist', []))) fa-solid text-primary @else fa-regular @endif fa-heart"></i>
              <span>Save to Wishlist</span>
            </button>
            <span class="text-muted opacity-50">&bull;</span>
            <button type="button" class="jyc-pdp-text-link" data-bs-toggle="modal" data-bs-target="#productEnquiryModal">
              <i class="fa-regular fa-comment-dots text-primary"></i>
              <span>Ask About Fit</span>
            </button>
          </div>

          <!-- Clean 3-Badge Trust Strip -->
          <div class="jyc-pdp-trust-strip">
            <div class="jyc-pdp-trust-item">
              <i class="fa-solid fa-money-bill-wave"></i>
              <span>Cash On Delivery Available</span>
            </div>
            <div class="jyc-pdp-trust-item">
              <i class="fa-solid fa-rotate"></i>
              <span>7 Day Exchange Policy</span>
            </div>
            <div class="jyc-pdp-trust-item">
              <i class="fa-solid fa-shield-halved"></i>
              <span>240+ GSM Quality Verified</span>
            </div>
          </div>

          <!-- Editorial Minimalist Accordions (Matches Screenshot Typography & Colors) -->
          <div class="accordion jyc-editorial-accordion mb-4" id="detailsAccordion">
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true">
                  Description
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#detailsAccordion">
                <div class="accordion-body">
                  <ul class="jyc-editorial-list">
                    <li><strong>Fabric &amp; GSM:</strong> {{ $descData['fabric'] ?? ($product->material ?: '100% Pure Combed Cotton, 240 GSM') }}</li>
                    <li><strong>Fit:</strong> {{ $descData['size'] ?? 'Oversized Drop-Shoulder' }}</li>
                    <li><strong>Colour:</strong> {{ $colors->isNotEmpty() ? $colors->implode(', ') : 'Studio Wash' }} (may vary slightly due to lighting)</li>
                    <li><strong>Finish / Print:</strong> {{ $descData['work'] ?? 'Bio-Washed High-Density Print' }}</li>
                    <li><strong>Weight:</strong> {{ $descData['weight'] ?? 'Approx 350g - 550g' }}</li>
                    <li><strong>Size Variation:</strong> +/- 0.5 inches</li>
                    <li><strong>Inside The Box:</strong> {{ $descData['whats_included'] ?? '1x ' . $product->name . ', 1x Matte Ziplock Pouch, ' . $brand['name'] . ' Drop Tag' }}</li>
                    <li><strong>Shipping:</strong> {{ $descData['dispatch_time'] ?? 'Dispatched in 24 Hours' }} &bull; Delivered across India in {{ $descData['delivery_time'] ?? '3-5 working days' }}.</li>
                    <li><strong>Wash Care:</strong> Cold machine wash inside-out. Do not iron directly on prints.</li>
                  </ul>
                  @if(!empty($descData['general_desc']))
                    <p class="mb-0" style="color: #18181b;">
                      <strong style="color: #09090b; font-weight: 600;">Bonus Hint:</strong> {{ $descData['general_desc'] }}
                    </p>
                  @endif
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                  Return &amp; Exchange
                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#detailsAccordion">
                <div class="accordion-body">
                  We offer a 7-day return and exchange policy from the date of delivery. Requests must be raised within 7 days of receiving your order with original tags and drop pouch intact. Shipped via <strong>Shiprocket Express</strong>.
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                  Community Q&amp;A ({{ $product->questions->count() }})
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#detailsAccordion">
                <div class="accordion-body">
                  @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-3 p-2 small" role="alert">
                      <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                  @endif

                  <div class="d-flex flex-column gap-3 mb-4">
                    @forelse($product->questions as $q)
                      <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                          <span class="text-dark fw-bold" style="font-size: 0.8rem;"><i class="fa-solid fa-circle-question me-1 text-primary"></i> Q: {{ $q->question_text }}</span>
                          <span class="text-secondary" style="font-size: 0.65rem;">{{ $q->created_at ? $q->created_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="text-secondary ps-3" style="font-size: 0.78rem;">
                          Asked by <strong class="text-dark">{{ $q->customer->first_name ?? 'Customer' }}</strong>
                        </div>
                        @if($q->answer_text)
                          <div class="mt-2 pt-2 border-top ps-3" style="font-size: 0.78rem;">
                            <span class="text-primary fw-semibold d-block mb-1"><i class="fa-solid fa-reply me-1"></i> {{ $brand['name'] }} Crew:</span>
                            <p class="mb-0 text-dark">{{ $q->answer_text }}</p>
                          </div>
                        @endif
                      </div>
                    @empty
                      <p class="text-secondary text-center py-2 mb-0" style="font-size: 0.78rem;">No questions asked yet. Drop the first one!</p>
                    @endforelse
                  </div>

                  <div class="pt-3 border-top">
                    <h6 class="text-dark font-label fw-bold text-uppercase mb-2" style="font-size: 0.8rem;">Ask about GSM, sizing, or wash care</h6>
                    @auth
                      <form action="{{ route('product.question.submit', $product->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                          <textarea name="question_text" class="form-control small" rows="2" placeholder="Ask about chest width, oversized fit, fabric GSM..." required></textarea>
                        </div>
                        <button type="submit" class="jyc-btn-dark py-2 px-4">SUBMIT QUESTION</button>
                      </form>
                    @else
                      <div class="p-3 text-center rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <p class="text-secondary mb-2" style="font-size: 0.78rem;">Log in to ask a question about this drop.</p>
                        <a href="{{ route('customer.login') }}" class="jyc-btn-outline-dark py-1 px-4" style="font-size: 0.72rem;">LOG IN TO ASK</a>
                      </div>
                    @endauth
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- Customer Reviews -->
      @if($product->reviews && $product->reviews->isNotEmpty())
        <div class="mt-5 pt-4 border-top">
          <div class="jyc-section-head">
            <div>
              <h3 class="jyc-section-title">Verified Crew Reviews ({{ $product->reviews->count() }})</h3>
              <p class="text-secondary small mb-0">Average rating: <strong class="text-dark">{{ $product->average_rating }} / 5</strong></p>
            </div>
          </div>
          <div class="row g-3">
            @foreach($product->reviews->take(4) as $rev)
              <div class="col-md-6">
                <div class="p-3 rounded-3 h-100" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="text-primary small">
                      @for($s = 1; $s <= 5; $s++)
                        <i class="fa-{{ $s <= $rev->rating ? 'solid' : 'regular' }} fa-star"></i>
                      @endfor
                    </div>
                    <small class="text-secondary" style="font-size: 0.7rem;">{{ $rev->created_at ? $rev->created_at->format('M d, Y') : '' }}</small>
                  </div>
                  <p class="small text-dark mb-1" style="line-height: 1.5;">"{{ $rev->comment }}"</p>
                  <small class="text-secondary fw-semibold">— {{ $rev->customer->first_name ?? 'Verified Buyer' }}</small>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endif

      <!-- Related Drops -->
      @if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
        <div class="jyc-studio-home mt-5 pt-4 border-top">
          <div class="jyc-section-head">
            <div>
              <h3 class="jyc-section-title">Pair Your Fit With</h3>
              <p class="text-secondary small mb-0">More from this {{ $brand['name'] }} Streetwear Capsule</p>
            </div>
            <a href="{{ route('shop') }}" class="jyc-view-all">Shop All <i class="fa-solid fa-arrow-right ms-1"></i></a>
          </div>
          <div class="row g-3 g-md-4">
            @foreach ($relatedProducts as $rel)
              @include('partials.product_card', ['product' => $rel])
            @endforeach
          </div>
        </div>
      @endif

    </div>
  </section>

</div>

<!-- Product Fit Enquiry Modal -->
<div class="modal fade" id="productEnquiryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: #ffffff; color: #0b0f19; border: 1px solid #e2e8f0; border-radius: 14px;">
      <div class="modal-header border-bottom pb-3">
        <h5 class="modal-title font-display fw-bold d-flex align-items-center gap-2" style="color: #0b0f19;">
          <i class="fa-solid fa-bolt text-primary"></i> FIT &amp; STOCK ENQUIRY
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('contact.submit') }}" method="POST">
        @csrf
        <div class="modal-body py-4 px-4 text-start">
          <p class="small text-secondary mb-3">Ask about chest measurements, fit sizing, or colorway restock updates.</p>
          <div class="mb-3">
            <label class="form-label small text-dark fw-bold">Item</label>
            <input type="text" name="subject" class="form-control bg-light border text-dark" value="Streetwear Enquiry: {{ $product->name }} ({{ $product->sku ?: (strtoupper($brand['name']) . '-PRD-' . $product->id) }})" readonly style="background:#f8fafc !important; color:#0b0f19 !important; border-color:#cbd5e1 !important;">
          </div>
          <div class="mb-3">
            <label class="form-label small text-dark fw-bold">Your Name</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Aarav Mehta" required value="{{ auth()->check() ? auth()->user()->name : '' }}" style="background:#ffffff !important; color:#0b0f19 !important; border-color:#cbd5e1 !important;">
          </div>
          <div class="mb-3">
            <label class="form-label small text-dark fw-bold">Phone / WhatsApp</label>
            <input type="tel" name="phone" class="form-control" placeholder="+91 98765 43210" value="{{ auth()->check() && auth()->user()->customer ? auth()->user()->customer->phone : '' }}" style="background:#ffffff !important; color:#0b0f19 !important; border-color:#cbd5e1 !important;">
          </div>
          <div class="mb-3">
            <label class="form-label small text-dark fw-bold">Email</label>
            <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="{{ auth()->check() ? auth()->user()->email : '' }}" style="background:#ffffff !important; color:#0b0f19 !important; border-color:#cbd5e1 !important;">
          </div>
          <div class="mb-3">
            <label class="form-label small text-dark fw-bold">Message</label>
            <textarea name="message" class="form-control" rows="3" required style="background:#ffffff !important; color:#0b0f19 !important; border-color:#cbd5e1 !important;">Hey {{ $brand['name'] }}, I want to check sizing/details for {{ $product->name }}.</textarea>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="jyc-btn-outline-dark px-4 py-2" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="jyc-btn-dark px-4 py-2">SEND ENQUIRY</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Image Lightbox Modal -->
<div class="modal fade" id="imageZoomModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content bg-black text-center border-gold p-2">
      <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom border-secondary">
        <span class="text-gold font-display small"><i class="fa-solid fa-bolt me-2"></i>{{ $product->name }} — Detail View</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0 overflow-auto text-center" style="max-height: 85vh;">
        <img id="modalZoomImg" src="" alt="{{ $product->name }}" class="img-fluid" style="max-height: 82vh; object-fit: contain;">
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let selectedStreetSize = "{{ $defaultSize }}";
  let selectedColor = "{{ $defaultColor }}";

  function openImageZoom(event) {
      if (event) event.stopPropagation();
      document.getElementById('modalZoomImg').src = document.getElementById('mainProductImg').src;
      new bootstrap.Modal(document.getElementById('imageZoomModal')).show();
  }

  function selectStreetSizeAll(sizeName, railBtn) {
      selectedStreetSize = sizeName;
      document.querySelectorAll('.rail-size-btn').forEach(b => {
          b.classList.remove('btn-dark', 'text-white');
          b.classList.add('btn-outline-secondary', 'text-dark');
      });
      if (railBtn) {
          railBtn.classList.remove('btn-outline-secondary', 'text-dark');
          railBtn.classList.add('btn-dark', 'text-white');
      }
      document.querySelectorAll('.cout-size-btn').forEach(b => {
          const match = b.textContent.trim().toUpperCase() === sizeName.toUpperCase();
          b.classList.toggle('active', match);
          b.classList.toggle('btn-dark', match);
          b.classList.toggle('text-white', match);
          b.classList.toggle('btn-outline-secondary', !match);
          b.classList.toggle('text-dark', !match);
      });
      showToast("Selected size: " + sizeName);
  }

  function selectStreetSize(btn, sizeName) {
      document.querySelectorAll('.cout-size-btn').forEach(b => {
          b.classList.remove('active');
      });
      btn.classList.add('active');
      selectedStreetSize = sizeName;

      document.querySelectorAll('.rail-size-btn').forEach(b => {
          const match = b.textContent.trim().toUpperCase() === sizeName.toUpperCase();
          b.classList.toggle('btn-dark', match);
          b.classList.toggle('text-white', match);
          b.classList.toggle('btn-outline-secondary', !match);
          b.classList.toggle('text-dark', !match);
      });

      showToast("Selected size: " + sizeName);
  }

  function selectStreetColor(btn, colorName) {
      document.querySelectorAll('.cout-color-btn').forEach(b => {
          b.classList.remove('active');
      });
      btn.classList.add('active');
      selectedColor = colorName;
      showToast("Selected colorway: " + colorName);
  }

  function swapMainImage(src, element) {
      document.getElementById('mainProductImg').src = src;
      document.querySelectorAll('.thumb-box').forEach(box => { box.style.borderColor = '#e2e8f0'; });
      element.style.borderColor = '#0b0f19';
  }

  function addToBag(productId) {
      fetch("{{ route('cart.add') }}", {
          method: "POST",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken, "Accept": "application/json" },
          body: JSON.stringify({ product_id: productId, quantity: 1, size: selectedStreetSize, color: selectedColor })
      })
      .then(res => res.json())
      .then(data => {
          if(data.success) {
              showToast((data.message || 'Added to bag!') + " (" + selectedStreetSize + " / " + selectedColor + ")");
              const counter = document.getElementById('headerCartCount');
              if(counter) counter.innerText = data.cart_count;
          } else {
              showToast(data.message || 'Could not add item.');
          }
      });
  }

  function buyNow(productId, el) {
      const btn = el || (typeof event !== 'undefined' ? event.currentTarget : null);
      const originalHtml = btn ? btn.innerHTML : '';
      if (btn) {
          btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin fs-5"></i> LOADING...';
          btn.disabled = true;
      }

      fetch("{{ route('cart.add') }}", {
          method: "POST",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken, "Accept": "application/json" },
          body: JSON.stringify({ product_id: productId, quantity: 1, size: selectedStreetSize, color: selectedColor })
      })
      .then(res => res.json())
      .then(data => {
          if (data.success) {
              window.location.href = "{{ route('checkout') }}";
          } else {
              if (btn) {
                  btn.innerHTML = originalHtml;
                  btn.disabled = false;
              }
              showToast(data.message || 'Something went wrong.');
          }
      });
  }

  // Interactive 3D Depth-of-Field Multi-Image Gallery Controller
  document.addEventListener('DOMContentLoaded', function() {
      const wrap = document.getElementById('jyc3dWrap');
      const stage = document.getElementById('jyc3dStage');
      const thumbStrip = document.getElementById('pdpThumbStrip');
      const cards = Array.from(document.querySelectorAll('.jyc-pdp-3d-item'));
      const thumbs = Array.from(document.querySelectorAll('.jyc-3d-thumb'));
      const lookTitle = document.getElementById('jyc3dLookTitle');
      const scrollText = document.getElementById('jyc3dScrollText');
      const mainImgEl = document.getElementById('mainProductImg');

      if (wrap && cards.length) {
          const maxIdx = Math.max(0, cards.length - 1);
          let targetProgress = 0;
          let currentProgress = 0;
          let tiltX = 0;
          let tiltY = 0;
          let wheelLock = false;

          function goToAngle(idx) {
              targetProgress = Math.max(0, Math.min(maxIdx, idx));
          }

          let lastActiveIdx = -1;

          function render3DFrame() {
              currentProgress += (targetProgress - currentProgress) * 0.16;
              if (Math.abs(targetProgress - currentProgress) < 0.0005) {
                  currentProgress = targetProgress;
              }

              const activeIdx = Math.max(0, Math.min(maxIdx, Math.round(currentProgress)));

              cards.forEach((card, i) => {
                  const offset = i - currentProgress;
                  let tx = -50;
                  let ty = -50;
                  let tz = 0;
                  let sc = 1;
                  let ry = 0;
                  let rx = 0;
                  let blur = 0;
                  let op = 1;
                  let zIdx = 20 - Math.round(Math.abs(offset) * 3);

                  if (offset >= 0) {
                      tx = -50 - offset * 30;
                      ty = -50 - offset * 5;
                      tz = -offset * 220;
                      sc = Math.max(0.42, 1 - offset * 0.21);
                      ry = Math.min(18, offset * 9);
                      blur = Math.min(8, offset * 2.8);
                      op = Math.max(0.28, 1 - offset * 0.22);
                  } else {
                      const past = -offset;
                      tx = -50 + past * 52;
                      ty = -50 + past * 4;
                      tz = past * 200;
                      sc = 1 + past * 0.15;
                      ry = -past * 14;
                      blur = Math.min(9, past * 6.5);
                      op = Math.max(0, 1 - past * 1.9);
                      zIdx = 25;
                  }

                  if (Math.abs(offset) < 0.35) {
                      ry += tiltY;
                      rx += tiltX;
                  }

                  card.style.transform = `translate(${tx}%, ${ty}%) translateZ(${tz}px) rotateY(${ry}deg) rotateX(${rx}deg) scale(${sc})`;
                  card.style.filter = blur > 0.15 ? `blur(${blur.toFixed(1)}px)` : 'none';
                  card.style.opacity = op.toFixed(3);
                  card.style.zIndex = zIdx;
                  card.style.pointerEvents = op > 0.15 ? 'auto' : 'none';
              });

              if (activeIdx !== lastActiveIdx) {
                  lastActiveIdx = activeIdx;
                  const activeCard = cards[activeIdx];
                  if (lookTitle && activeCard) {
                      lookTitle.innerHTML = `<i class="fa-solid fa-cube text-info me-1"></i> ${activeCard.dataset.look} • ${activeCard.dataset.sub}`;
                  }
                  if (mainImgEl && activeCard && activeCard.dataset.img) mainImgEl.src = activeCard.dataset.img;
                  if (scrollText) scrollText.textContent = `${String(activeIdx + 1).padStart(2, '0')} / ${String(cards.length).padStart(2, '0')} • SCROLL FOR 3D`;
                  thumbs.forEach((tb, tIdx) => {
                      const isCurr = tIdx === activeIdx;
                      tb.classList.toggle('active', isCurr);
                      tb.style.borderColor = isCurr ? '#0b0f19' : '#e2e8f0';
                  });
              }

              requestAnimationFrame(render3DFrame);
          }

          function handleWheelOnGallery(e) {
              if (maxIdx === 0) return;
              const delta = Math.abs(e.deltaY) >= Math.abs(e.deltaX) ? e.deltaY : e.deltaX;
              const atStart = targetProgress <= 0.02 && delta < 0;
              const atEnd = targetProgress >= maxIdx - 0.02 && delta > 0;
              if (atStart || atEnd) return;

              e.preventDefault();
              if (!wheelLock) {
                  wheelLock = true;
                  const dir = delta > 0 ? 1 : -1;
                  goToAngle(Math.round(targetProgress) + dir);
                  setTimeout(() => { wheelLock = false; }, 210);
              }
          }

          // Wheel over the 3D gallery OR over the small thumbnails strip scrolls through angles in 3D
          if (stage) {
              stage.addEventListener('wheel', handleWheelOnGallery, { passive: false });
              stage.addEventListener('mousemove', (e) => {
                  const r = stage.getBoundingClientRect();
                  const nx = ((e.clientX - r.left) / r.width) - 0.5;
                  const ny = ((e.clientY - r.top) / r.height) - 0.5;
                  tiltY = nx * 10;
                  tiltX = -ny * 7;
              });
              stage.addEventListener('mouseleave', () => { tiltX = 0; tiltY = 0; });

              let touchStartX = 0;
              stage.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
              stage.addEventListener('touchend', (e) => {
                  const diff = touchStartX - e.changedTouches[0].screenX;
                  if (Math.abs(diff) > 35) {
                      goToAngle(Math.round(targetProgress) + (diff > 0 ? 1 : -1));
                  }
              }, { passive: true });
          }

          if (thumbStrip) {
              thumbStrip.addEventListener('wheel', handleWheelOnGallery, { passive: false });
          }

          cards.forEach((card, i) => {
              card.addEventListener('click', () => {
                  if (Math.abs(i - targetProgress) < 0.35) {
                      const zoomImg = document.getElementById('modalZoomImg');
                      if (zoomImg && card.dataset.img) {
                          zoomImg.src = card.dataset.img;
                          new bootstrap.Modal(document.getElementById('imageZoomModal')).show();
                      }
                  } else {
                      goToAngle(i);
                  }
              });
          });

          thumbs.forEach((tb, i) => tb.addEventListener('click', () => goToAngle(i)));
          document.getElementById('jyc3dPrevBtn')?.addEventListener('click', () => goToAngle(Math.round(targetProgress) - 1));
          document.getElementById('jyc3dNextBtn')?.addEventListener('click', () => goToAngle(Math.round(targetProgress) + 1));

          requestAnimationFrame(render3DFrame);
      }
  });
</script>
@endpush
