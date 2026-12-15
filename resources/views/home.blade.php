@extends('layouts.app')

@section('title', $brand['name'] . ' — ' . $brand['full_name'] . ' | ' . $brand['tagline'])
@section('meta_description', $brand['description'] . ' — ' . $brand['full_name'] . ' (' . $brand['domain'] . ').')
@section('meta_keywords', $brand['name'] . ', ' . $brand['full_name'] . ', ' . $brand['domain'] . ', ' . $brand['tagline'] . ', oversized tees, streetwear, hoodies, cargos')

@section('content')
<div class="jyc-studio-home">

  {{-- Dynamic Capsule Switcher Bar from DB Categories --}}
  <div class="jyc-capsule-strip">
    <div class="container">
      <div class="jyc-capsule-pills">
        <a href="{{ route('shop') }}" class="jyc-capsule-pill active">All Drops</a>
        @if(isset($categories) && $categories->isNotEmpty())
          @foreach($categories as $cat)
            <a href="{{ $cat->url }}" class="jyc-capsule-pill">{{ $cat->name }}</a>
          @endforeach
        @endif
      </div>
    </div>
  </div>

  {{-- 1. Editorial Studio Hero Banner + Floating 3-Thumb Drop Dock --}}
  @php
    $activeGender = $currentGender ?? \App\Support\StoreGender::current();
    $isWomen = ($activeGender === 'women');
    $heroSlides = [];
    $heroImageFallbacks = $isWomen ? [
      ['bg' => 'images/women_hero_studio.jpg', 'eyebrow' => 'EASY ON CAMPUS // WOMEN', 'tag' => strtoupper($brand['name']) . ' WOMEN • ' . strtoupper($brand['domain']), 'link' => route('shop')],
      ['bg' => 'images/women_prod_tee_red.jpg', 'eyebrow' => 'GRAPHIC & ACID WASH TEES', 'tag' => 'WOMEN DROP 01 // FRESH CUTS', 'link' => route('oversized-tees')],
      ['bg' => 'images/women_cat_hoodies.jpg', 'eyebrow' => 'CROPPED HOODIES & PARACHUTE CARGOS', 'tag' => 'SAVE UP TO 25% ON PACKS', 'link' => route('drop-packs')],
    ] : [
      ['bg' => 'images/hero_studio_1.jpg', 'eyebrow' => 'EVERYDAY GEN-Z CHOICE // MEN', 'tag' => strtoupper($brand['name']) . ' MEN • ' . strtoupper($brand['domain']), 'link' => route('oversized-tees')],
      ['bg' => 'images/hero_studio_2.jpg', 'eyebrow' => '240 GSM ACID WASH LAB', 'tag' => 'DROP 01 // FRESH CUTS', 'link' => route('shirts')],
      ['bg' => 'images/hero_studio_3.jpg', 'eyebrow' => 'WINTER & CAMPUS CAPSULE', 'tag' => 'SAVE UP TO 25% ON PACKS', 'link' => route('drop-packs')],
    ];

    if (isset($banners) && count($banners) > 0) {
        foreach ($banners as $idx => $b) {
            $fb = $heroImageFallbacks[$idx % count($heroImageFallbacks)];
            $rawImg = $b->image_path ?: $fb['bg'];
            // Upgrade legacy vector banner paths cleanly to the studio cyclorama banners
            if (\Illuminate\Support\Str::contains($rawImg, 'slider_banner_')) {
                $rawImg = $fb['bg'];
            }
            $bgUrl = str_starts_with($rawImg, '/') ? asset($rawImg) : asset('/' . ltrim($rawImg, '/'));
            $heroSlides[] = [
                'bg' => $bgUrl,
                'mobile_bg' => $b->mobile_image_path ? asset('/' . ltrim($b->mobile_image_path, '/')) : null,
                'eyebrow' => $fb['eyebrow'],
                'tag' => $fb['tag'],
                'title' => $b->title ?: ($isWomen ? 'Easy On Campus // Women' : 'New Arrivals // Season 01'),
                'subtitle' => $b->subtitle ?: ($isWomen ? 'Ribbed baby tees, wide-leg parachute cargos & boxy cropped hoodies for women.' : 'Heavyweight 240 GSM drop-shoulder tees, Cuban shirts & tactical cargos crafted for Gen-Z rotation.'),
                'btn_text' => $b->btn_text ?: 'SHOP NEW ARRIVALS',
                'btn_link' => $b->btn_link ?: $fb['link'],
            ];
        }
    } else {
        $heroSlides = [
            [
                'bg' => asset($heroImageFallbacks[0]['bg']),
                'mobile_bg' => null,
                'eyebrow' => $heroImageFallbacks[0]['eyebrow'],
                'tag' => $heroImageFallbacks[0]['tag'],
                'title' => $isWomen ? 'Easy On Campus // Women' : 'New Arrivals // Season 01',
                'subtitle' => $isWomen ? 'Ribbed baby tees, oversized graphic washes, cropped hoodies & parachute cargos built for women.' : 'Heavyweight 240 GSM combed cotton, boxy drop-shoulder silhouettes, and fade-proof acid washes. ' . $brand['tagline'] . '.',
                'btn_text' => 'SHOP ' . strtoupper($activeGender),
                'btn_link' => route('shop'),
            ],
            [
                'bg' => asset($heroImageFallbacks[1]['bg']),
                'mobile_bg' => null,
                'eyebrow' => $heroImageFallbacks[1]['eyebrow'],
                'tag' => $heroImageFallbacks[1]['tag'],
                'title' => $isWomen ? 'Graphic & Acid Wash Tees' : 'Cuban Shirts & Puff Prints',
                'subtitle' => $isWomen ? 'Soft 220–240 GSM combed cotton tees & layered boyfriend poplin shirts.' : 'Breezy camp-collar shirts, heavy plaid flannels, and crisp back-print graphic tees built to stand out.',
                'btn_text' => $isWomen ? 'EXPLORE TEES' : 'EXPLORE SHIRTS',
                'btn_link' => $isWomen ? route('oversized-tees') : route('shirts'),
            ],
            [
                'bg' => asset($heroImageFallbacks[2]['bg']),
                'mobile_bg' => null,
                'eyebrow' => $heroImageFallbacks[2]['eyebrow'],
                'tag' => $heroImageFallbacks[2]['tag'],
                'title' => $isWomen ? 'Cropped Hoodies & Track Pants' : 'Boxy Hoodies & Baggy Cargos',
                'subtitle' => $isWomen ? 'Boxy fleece cropped hoodies paired with wide-leg parachute & side-stripe pants.' : '400 GSM brushed fleece hoodies paired with 6-pocket parachute cargos for effortless streetwear fits.',
                'btn_text' => 'SHOP DROP PACKS',
                'btn_link' => route('drop-packs'),
            ],
        ];
    }
  @endphp

  <section class="jyc-hero-section">
    <div class="jyc-hero-slider hero-banner-slider" id="heroBannerSlider">
      <div class="jyc-hero-track" id="heroBannerTrack">
        @foreach($heroSlides as $index => $slide)
          <div class="jyc-hero-slide hero-banner-slide {{ $index === 0 ? 'active' : '' }}">
            <div class="jyc-hero-content">
              <div class="container">
                <div class="row align-items-center g-3 g-lg-4">
                  {{-- Mobile Full-Width Studio Banner Photo --}}
                  <div class="col-12 d-lg-none px-0">
                    <a href="{{ $slide['btn_link'] }}" class="jyc-hero-mobile-banner d-block">
                      <img src="{{ $slide['mobile_bg'] ?: $slide['bg'] }}" alt="{{ $slide['title'] }}">
                    </a>
                  </div>

                  {{-- Left Editorial Headline & CTAs on Pure Studio Space --}}
                  <div class="col-lg-5 text-center text-lg-start order-2 order-lg-1">
                    <span class="jyc-hero-eyebrow"><i class="fa-solid fa-bolt"></i> {{ $slide['eyebrow'] }}</span>
                    <h1 class="jyc-hero-title">
                      @php
                        $words = explode(' ', $slide['title']);
                        $half = max(1, (int) ceil(count($words) / 2));
                      @endphp
                      {{ implode(' ', array_slice($words, 0, $half)) }}
                      @if(count($words) > $half)
                        <br><span>{{ implode(' ', array_slice($words, $half)) }}</span>
                      @endif
                    </h1>
                    <p class="jyc-hero-subtitle mx-auto mx-lg-0">{{ $slide['subtitle'] }}</p>

                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-2 gap-md-3">
                      <a href="{{ $slide['btn_link'] }}" class="jyc-btn-dark">
                        {{ $slide['btn_text'] }} <i class="fa-solid fa-arrow-right ms-2"></i>
                      </a>
                      <a href="{{ route('gallery') }}" class="jyc-btn-outline-dark">
                        LOOKBOOK
                      </a>
                    </div>
                  </div>

                  {{-- Right Full Uncropped Wide Studio Banner Photo (Desktop) --}}
                  <div class="col-lg-7 d-none d-lg-block order-1 order-lg-2">
                    <a href="{{ $slide['btn_link'] }}" class="jyc-hero-studio-frame d-block">
                      <img src="{{ $slide['bg'] }}" alt="{{ $slide['title'] }}">
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <button class="hero-banner-arrow hero-banner-prev" id="heroBannerPrev" aria-label="Previous" style="background: rgba(255,255,255,0.9); color: #0b0f19; border-color: #cbd5e1;"><i class="fa-solid fa-chevron-left"></i></button>
      <button class="hero-banner-arrow hero-banner-next" id="heroBannerNext" aria-label="Next" style="background: rgba(255,255,255,0.9); color: #0b0f19; border-color: #cbd5e1;"><i class="fa-solid fa-chevron-right"></i></button>

      <div class="hero-banner-controls jyc-hero-controls">
        <span class="jyc-slide-counter" id="heroSlideCounter">01 / {{ str_pad(count($heroSlides), 2, '0', STR_PAD_LEFT) }}</span>
        <div class="hero-banner-dots">
          @foreach($heroSlides as $index => $slide)
            <span class="hero-banner-dot {{ $index === 0 ? 'active' : '' }}" data-idx="{{ $index }}"></span>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Floating 3 Quick-Drop Thumbnail Cards from DB Featured Drops --}}
    @if(isset($dockProducts) && $dockProducts->isNotEmpty())
      <div class="container text-center jyc-hero-dock-wrap">
        <div class="jyc-hero-dock">
          @foreach($dockProducts->take(3) as $dp)
            @php $dpImg = ($dp->images && $dp->images->isNotEmpty()) ? asset($dp->images->first()->file_path) : asset('images/cat_tees.jpg'); @endphp
            <a href="{{ route('product.show', $dp->slug) }}" class="jyc-dock-item" title="{{ $dp->name }}">
              <div class="jyc-dock-thumb"><img src="{{ $dpImg }}" alt="{{ $dp->name }}"></div>
              <span class="jyc-dock-label">{{ \Illuminate\Support\Str::limit($dp->name, 14) }}</span>
            </a>
          @endforeach
        </div>
      </div>
    @endif
  </section>

  {{-- Compact Text Category Quick-Filter Strip --}}
  @if(isset($categories) && $categories->isNotEmpty())
    <section class="jyc-mobile-cat-section py-2">
      <div class="container">
        <div class="jyc-mobile-cat-rail">
          <a href="{{ route('shop') }}" class="jyc-cat-text-pill active">All Drops</a>
          @foreach($categories as $cat)
            <a href="{{ $cat->url }}" class="jyc-cat-text-pill">{{ $cat->name }}</a>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- Trending Now Horizontal Swipe Strip (Strictly Driven by Admin is_trending flag) --}}
  @if(isset($trendingProducts) && $trendingProducts->isNotEmpty())
    <section class="py-3 py-md-4">
      <div class="container">
        <div class="jyc-section-head">
          <h2 class="jyc-section-title">Trending Now</h2>
          <a href="{{ route('shop', ['sort_by' => 'popular']) }}" class="jyc-view-all-pill">View All</a>
        </div>
        <div class="jyc-trending-rail" id="jycTrendingRail">
          @foreach($trendingProducts as $product)
            <div class="jyc-trending-slide">
              @php $tImg = ($product->images && $product->images->isNotEmpty()) ? asset(ltrim($product->images->first()->file_path, '/')) : asset($isWomen ? 'images/women_cat_baby_tees.jpg' : 'images/cat_tees.jpg'); @endphp
              <div class="plp-card h-100">
                <div class="plp-card-img-wrap">
                  <a href="{{ route('product.show', $product->slug) }}">
                    <img src="{{ $tImg }}" alt="{{ $product->name }}" class="plp-card-img">
                  </a>
                  <button class="plp-wishlist-btn" onclick="toggleWishlist({{ $product->id }}, this)" title="Save Item">
                    <i class="fa-regular fa-heart"></i>
                  </button>
                </div>
                <div class="plp-card-body d-flex flex-column">
                  <p class="plp-card-name mb-1 text-truncate"><a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a></p>
                  <div class="d-flex justify-content-between align-items-center mt-auto">
                    <p class="plp-card-price mb-0">
                      ₹{{ number_format(($product->sale_price && $product->sale_price < $product->price) ? $product->sale_price : $product->price, 0) }}
                      @if($product->sale_price && $product->sale_price < $product->price)
                        <small class="text-decoration-line-through text-muted ms-1" style="font-size:0.72rem;">₹{{ number_format($product->price, 0) }}</small>
                      @endif
                    </p>
                    <button class="jyc-mini-add-btn" onclick="addToBag({{ $product->id }})" title="Add to Bag"><i class="fa-solid fa-bag-shopping me-1"></i>Add</button>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- Watch & Shop Video Reels Horizontal Scroll Strip (100% Dynamic from Admin -> Video Reels) --}}
  @if(isset($homeReels) && $homeReels->isNotEmpty())
    <section class="jyc-reels-section py-4" id="jycReelsSection">
      <div class="container">
        <div class="jyc-section-head">
          <div>
            <span class="font-label small fw-bold text-primary d-block mb-1" style="letter-spacing:0.12em;">WATCH &amp; SHOP · IN MOTION</span>
            <h2 class="jyc-section-title">Streetwear Reels</h2>
          </div>
          <div class="d-none d-md-flex align-items-center gap-2">
            <button type="button" class="jyc-reel-nav-btn" id="jycReelPrevBtn" aria-label="Scroll Reels Left"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="jyc-reel-nav-btn" id="jycReelNextBtn" aria-label="Scroll Reels Right"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>

        <div class="jyc-reels-rail" id="jycReelsRail">
          @foreach($homeReels as $rIdx => $reel)
            @php
              $linkedProduct = $reel->product;
              $linkedUrl = $linkedProduct ? route('product.show', $linkedProduct->slug) : null;
              $linkedImg = ($linkedProduct && $linkedProduct->images && $linkedProduct->images->isNotEmpty())
                  ? asset(ltrim($linkedProduct->images->first()->file_path, '/'))
                  : $reel->resolved_poster_url;
            @endphp
            <div class="jyc-reel-card"
                 data-reel-index="{{ $rIdx }}"
                 data-reel-title="{{ $reel->title }}"
                 data-reel-caption="{{ $reel->caption }}"
                 data-reel-direct="{{ $reel->is_direct_video ? '1' : '0' }}"
                 data-reel-src="{{ $reel->embed_url ?: $reel->resolved_video_url }}"
                 data-reel-poster="{{ $reel->resolved_poster_url }}"
                 data-product-name="{{ $linkedProduct->name ?? '' }}"
                 data-product-price="{{ $linkedProduct ? ($brand['currency'] . number_format(($linkedProduct->sale_price && $linkedProduct->sale_price < $linkedProduct->price) ? $linkedProduct->sale_price : $linkedProduct->price, 0)) : '' }}"
                 data-product-url="{{ $linkedUrl ?? '' }}"
                 data-product-id="{{ $linkedProduct->id ?? '' }}">
              <div class="jyc-reel-media" onclick="window.openJycReelModal({{ $rIdx }})">
                @if($reel->is_direct_video)
                  <video class="jyc-reel-video"
                         src="{{ $reel->resolved_video_url }}"
                         poster="{{ $reel->resolved_poster_url }}"
                         muted
                         loop
                         playsinline
                         preload="metadata"></video>
                @else
                  <img src="{{ $reel->resolved_poster_url }}" alt="{{ $reel->title }}" class="jyc-reel-poster">
                @endif

                <div class="jyc-reel-top-bar">
                  @if($reel->badge_text)
                    <span class="jyc-reel-badge">{{ strtoupper($reel->badge_text) }}</span>
                  @else
                    <span></span>
                  @endif
                  @if($reel->is_direct_video)
                    <button type="button" class="jyc-reel-mute-btn" onclick="event.stopPropagation(); window.toggleReelInlineMute(this);" aria-label="Toggle sound">
                      <i class="fa-solid fa-volume-xmark"></i>
                    </button>
                  @endif
                </div>

                <div class="jyc-reel-center-play">
                  <i class="fa-solid fa-play"></i>
                </div>

                <div class="jyc-reel-bottom-meta">
                  <p class="jyc-reel-title mb-0">{{ $reel->title }}</p>
                  @if($reel->caption)
                    <p class="jyc-reel-caption mb-0">{{ \Illuminate\Support\Str::limit($reel->caption, 48) }}</p>
                  @endif
                </div>
              </div>

              @if($linkedProduct)
                <div class="jyc-reel-product-bar">
                  <a href="{{ $linkedUrl }}" class="jyc-reel-prod-link">
                    <img src="{{ $linkedImg }}" alt="{{ $linkedProduct->name }}" class="jyc-reel-prod-thumb">
                    <div class="min-w-0">
                      <span class="jyc-reel-prod-name">{{ $linkedProduct->name }}</span>
                      <span class="jyc-reel-prod-price">{{ $brand['currency'] }}{{ number_format(($linkedProduct->sale_price && $linkedProduct->sale_price < $linkedProduct->price) ? $linkedProduct->sale_price : $linkedProduct->price, 0) }}</span>
                    </div>
                  </a>
                  <button type="button" class="jyc-reel-bag-btn" onclick="addToBag({{ $linkedProduct->id }})" title="Add to Bag">
                    <i class="fa-solid fa-bag-shopping"></i>
                  </button>
                </div>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- Fullscreen / Theater Reel Player Modal -->
    <div class="modal fade" id="jycReelModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content bg-black text-white border border-secondary border-opacity-50 overflow-hidden" style="border-radius: 18px;">
          <div class="position-relative" style="aspect-ratio: 9 / 15; background: #000;">
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Close" style="background-color: rgba(0,0,0,0.65); padding: 10px; border-radius: 50%; opacity: 1;"></button>
            <div id="jycReelModalPlayerHost" class="w-100 h-100 d-flex align-items-center justify-content-center"></div>
            <button type="button" class="jyc-reel-modal-nav prev" onclick="window.stepJycReelModal(-1)" aria-label="Previous Reel"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="jyc-reel-modal-nav next" onclick="window.stepJycReelModal(1)" aria-label="Next Reel"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
          <div class="p-3 bg-dark border-top border-secondary border-opacity-25">
            <h6 class="fw-bold mb-1 text-white" id="jycReelModalTitle"></h6>
            <p class="small text-secondary mb-2" id="jycReelModalCaption"></p>
            <div id="jycReelModalProductWrap" class="d-none pt-2 border-top border-secondary border-opacity-25 d-flex align-items-center justify-content-between gap-2">
              <div class="min-w-0">
                <span class="d-block small fw-semibold text-white text-truncate" id="jycReelModalProdName"></span>
                <span class="small fw-bold text-info" id="jycReelModalProdPrice"></span>
              </div>
              <a href="#" id="jycReelModalProdUrl" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold flex-shrink-0">Shop Fit</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif

  {{-- 2. Dynamic Shop By Size Bar --}}
  <section class="jyc-size-section">
    <div class="container">
      <h2 class="jyc-size-heading">Shop By Size</h2>
      <div class="jyc-size-pills">
        @foreach(($availableSizes ?? collect(['XS', 'S', 'M', 'L', 'XL', 'XXL'])) as $sz)
          <a href="{{ route('shop', ['sizes' => [$sz]]) }}" class="jyc-size-pill">{{ $sz }}</a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 3. NEW ARRIVALS — Clean 2-Col Mobile / 4-Col Desktop Lookbook Grid + Infinite Scroll --}}
  <section id="home-infinite-products" class="py-4 py-md-5">
    <div class="container">
      <div class="jyc-section-head">
        <div>
          <h2 class="jyc-section-title">New Arrivals • {{ ucfirst($activeGender) }}</h2>
          <p class="text-secondary small mb-0 d-none d-md-block">{{ $isWomen ? 'Baby tees, wide-leg parachute cargos, cropped hoodies & layered shirts' : 'Fresh 240 GSM oversized tees, Cuban shirts, hoodies & cargos' }}</p>
        </div>
        <a href="{{ route('shop', ['sort_by' => 'newest']) }}" class="jyc-view-all-pill">View All</a>
      </div>

      <div class="row g-3 g-md-4" id="homeProductGrid">
        @foreach($initialProducts as $product)
          @include('partials.product_card', ['product' => $product])
        @endforeach
      </div>

      @include('partials.scroll_sentinel', [
        'paginator' => $initialProducts,
        'sentinelId' => 'infiniteScrollSentinel',
        'loaderId' => 'infiniteLoader',
        'loadingText' => 'LOADING MORE DROPS...',
        'endText' => "YOU'VE VIEWED ALL NEW ARRIVALS",
      ])
    </div>
  </section>

  {{-- 4. Interactive Featured Product Spotlight (with Size Picker & Instant Add To Cart) --}}
  @if(isset($spotlightProducts) && $spotlightProducts->isNotEmpty())
    @php
      $spotlightJson = $spotlightProducts->map(function($sp) {
          $img = ($sp->images && $sp->images->isNotEmpty()) ? asset($sp->images->first()->file_path) : asset('images/cat_tees.jpg');
          $sizes = $sp->variants && $sp->variants->isNotEmpty()
              ? $sp->variants->pluck('size')->filter()->unique()->values()->all()
              : ['S', 'M', 'L', 'XL', 'XXL'];
          $color = ($sp->variants && $sp->variants->isNotEmpty() && $sp->variants->first()->color)
              ? $sp->variants->first()->color
              : 'Black';
          return [
              'id' => $sp->id,
              'name' => $sp->name,
              'category' => $sp->category->name ?? 'Streetwear Drop',
              'price' => '₹' . number_format($sp->price, 2),
              'url' => route('product.show', $sp->slug),
              'img' => $img,
              'sizes' => $sizes,
              'color' => $color,
          ];
      })->values();
      $firstSpot = $spotlightJson->first();
    @endphp
    <section class="jyc-spotlight-section" id="jycSpotlight">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-md-6">
            <div class="jyc-spotlight-media">
              <img id="spotImg" src="{{ $firstSpot['img'] }}" alt="{{ $firstSpot['name'] }}">
              <button type="button" class="jyc-spotlight-arrow prev" id="spotPrevBtn" aria-label="Previous featured product"><i class="fa-solid fa-chevron-left"></i></button>
              <button type="button" class="jyc-spotlight-arrow next" id="spotNextBtn" aria-label="Next featured product"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
          </div>
          <div class="col-md-6">
            <span class="text-uppercase font-label fw-bold text-primary d-block mb-1" id="spotCategory" style="font-size:0.72rem; letter-spacing:0.14em;">{{ $firstSpot['category'] }}</span>
            <h2 class="font-display fw-bold mb-2" style="font-size: 1.65rem; color: #0b0f19;">
              <a href="{{ $firstSpot['url'] }}" id="spotTitleLink" class="text-decoration-none" style="color: #0b0f19;">{{ $firstSpot['name'] }}</a>
            </h2>
            <p class="fw-bold mb-1" id="spotPrice" style="font-size: 1.2rem; color: #0b0f19;">{{ $firstSpot['price'] }}</p>
            <p class="text-secondary small mb-4">Tax included. Free express shipping over ₹{{ number_format((float)\App\Models\Setting::getVal('shipping_rate_limit', 1999), 0) }}.</p>

            <div class="mb-4">
              <label class="font-label small fw-bold text-secondary d-block mb-2" style="letter-spacing: 0.08em;">SIZE: <span id="spotSelectedSize" class="text-dark">{{ $firstSpot['sizes'][0] ?? 'L' }}</span></label>
              <div class="d-flex flex-wrap gap-2" id="spotSizeGroup">
                @foreach($firstSpot['sizes'] as $sIdx => $sz)
                  <button type="button" class="jyc-spotlight-size-btn {{ $sIdx === 0 ? 'active' : '' }}" data-size="{{ $sz }}">{{ $sz }}</button>
                @endforeach
              </div>
            </div>

            <div class="d-grid gap-2">
              <button type="button" id="spotAddToCartBtn" class="jyc-btn-dark py-3">
                <i class="fa-solid fa-bag-shopping me-2"></i> ADD TO CART
              </button>
              <a href="{{ $firstSpot['url'] }}" id="spotDetailsLink" class="jyc-btn-outline-dark py-2 text-center">
                VIEW FULL PRODUCT SPECS
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  @endif

  {{-- 5. Dynamic Shop By Collection (From DB Categories) --}}
  <section class="py-5">
    <div class="container">
      <div class="jyc-section-head">
        <h2 class="jyc-section-title">Shop By Collection</h2>
        <a href="{{ route('shop') }}" class="jyc-view-all">Explore All <i class="fa-solid fa-arrow-right ms-1"></i></a>
      </div>

      @if(isset($categories) && $categories->isNotEmpty())
        @php $leadCats = $categories->take(2)->values(); @endphp
        <div class="row g-3 g-md-4 mb-4">
          @foreach($leadCats as $lcIdx => $leadCat)
            @php
              $catFirstImg = $leadCat->products?->first()?->images?->first()?->file_path;
              $rawLead = $leadCat->image ?: ($catFirstImg ?: ($isWomen ? 'images/women_cat_baby_tees.jpg' : 'images/cat_tees.jpg'));
              $leadImg = asset(ltrim($rawLead, '/'));
            @endphp
            <div class="col-md-6">
              <a href="{{ $leadCat->url }}" class="jyc-collection-card">
                <img src="{{ $leadImg }}" alt="{{ $leadCat->name }}">
                <div class="jyc-collection-overlay">
                  <span class="badge {{ $lcIdx === 0 ? 'bg-white text-dark' : 'text-white' }} font-label mb-2 align-self-start px-2 py-1" style="{{ $lcIdx === 1 ? 'background: #2563eb;' : '' }} font-size:0.65rem; letter-spacing:0.1em;">{{ $leadCat->products_count ?? 0 }} DROPS LIVE</span>
                  <h3 class="text-white font-display fw-bold mb-1" style="font-size: 1.75rem;">{{ strtoupper($leadCat->name) }}</h3>
                  <p class="text-white-50 small mb-2">{{ \Illuminate\Support\Str::limit($leadCat->description ?: 'Heavyweight Gen-Z streetwear drops.', 68) }}</p>
                  <span class="text-white font-label small fw-bold" style="letter-spacing:0.12em;">SHOP COLLECTION <i class="fa-solid fa-arrow-right ms-1"></i></span>
                </div>
              </a>
            </div>
          @endforeach
        </div>

        {{-- Dynamic Category Visual Strip --}}
        <div class="row g-3">
          @foreach($categories as $cat)
            @php
              $catProdImg = $cat->products?->first()?->images?->first()?->file_path;
              $rawCat = $cat->image ?: ($catProdImg ?: ($isWomen ? 'images/women_cat_baby_tees.jpg' : 'images/cat_tees.jpg'));
              $catImg = asset(ltrim($rawCat, '/'));
            @endphp
            <div class="col-6 col-lg-3">
              <a href="{{ $cat->url }}" class="sbc-card d-block" style="height: 220px;">
                <img src="{{ $catImg }}" alt="{{ $cat->name }}">
                <div class="sbc-card-overlay"></div>
                <div class="sbc-card-content">
                  <div class="sbc-card-text">
                    <h3 class="sbc-card-title fs-6">{{ strtoupper($cat->name) }}</h3>
                    <span class="sbc-shop-now">{{ $cat->products_count ?? 0 }} DROPS <i class="fa-solid fa-arrow-right ms-1"></i></span>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  {{-- 6. Handpicked For You + Tabbed Category Grid --}}
  @if(isset($handpickedProducts) && $handpickedProducts->isNotEmpty())
    <section class="py-4" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
      <div class="container">
        <div class="jyc-section-head">
          <h2 class="jyc-section-title">Handpicked For You</h2>
          <a href="{{ route('shop', ['sort_by' => 'popular']) }}" class="jyc-view-all">Most Popular <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-3 g-md-4">
          @foreach($handpickedProducts->take(4) as $product)
            @include('partials.product_card', ['product' => $product])
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if(isset($tabProducts) && $tabProducts->isNotEmpty())
    <section class="py-5">
      <div class="container">
        <div class="d-flex flex-nowrap flex-md-wrap justify-content-start justify-content-md-center gap-2 mb-4 overflow-auto pb-2" id="jycCategoryTabs" style="scrollbar-width:none; -webkit-overflow-scrolling:touch;">
          <button type="button" class="jyc-tab-btn active" data-filter="all">All Drops</button>
          @foreach($categories as $cat)
            <button type="button" class="jyc-tab-btn" data-filter="{{ $cat->slug }}">{{ $cat->name }}</button>
          @endforeach
        </div>

        <div class="row g-3 g-md-4" id="jycTabbedGrid">
          @foreach($tabProducts as $idx => $product)
            <div class="col-6 col-md-4 col-lg-3 jyc-tab-item" data-cat="{{ $product->category->slug ?? 'all' }}" style="{{ $idx >= 8 ? 'display:none;' : '' }}">
              @php $imgPath = ($product->images && $product->images->isNotEmpty()) ? asset($product->images->first()->file_path) : asset('images/cat_tees.jpg'); @endphp
              <div class="plp-card h-100">
                <div class="plp-card-img-wrap">
                  <a href="{{ route('product.show', $product->slug) }}">
                    <img src="{{ $imgPath }}" alt="{{ $product->name }}" class="plp-card-img">
                  </a>
                  <button class="plp-wishlist-btn" onclick="toggleWishlist({{ $product->id }}, this)">
                    <i class="fa-regular fa-heart"></i>
                  </button>
                </div>
                <div class="plp-card-body d-flex flex-column">
                  <small class="d-block font-label mb-1" style="font-size: 0.62rem;">{{ strtoupper($product->category->name ?? ($brand['name'] . ' DROP')) }}</small>
                  <p class="plp-card-name mb-1"><a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a></p>
                  <p class="plp-card-price mb-2">{{ $brand['currency'] }}{{ number_format($product->price, 0) }}</p>
                  <div class="plp-card-footer mt-auto d-flex justify-content-between align-items-center">
                    <span class="badge" style="font-size:0.58rem;">{{ strtoupper($brand['name']) }} STUDIO</span>
                    <button class="plp-cart-btn" onclick="addToBag({{ $product->id }})" title="Add to Bag"><i class="fa-solid fa-bag-shopping"></i></button>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div class="text-center mt-4">
          <a href="{{ route('shop') }}" class="jyc-btn-dark px-5">VIEW FULL CATALOG</a>
        </div>
      </div>
    </section>
  @endif

</div>

{{-- 7. The JYC Standard + Authentic Drop Pass --}}
@php
  $featuredSample = ($spotlightProducts->first() ?? $initialProducts->first());
  $sectionLiveCount = \App\Models\Product::where('is_active', true)->forGender($activeGender)->count();
@endphp
<section class="promise-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5">
        <div class="promise-media-frame position-relative">
          <img src="{{ asset($isWomen ? 'images/women_cat_hoodies.jpg' : 'images/fabric_gsm.jpg') }}" alt="{{ ucfirst($activeGender) }} Studio Grade Fabric">
          <span class="badge bg-gold text-dark font-label position-absolute bottom-0 start-0 m-3 px-3 py-2 text-uppercase" style="letter-spacing: 0.1em; background: var(--gold); color: #0b0f19 !important; font-weight: 800; box-shadow: 0 4px 15px rgba(0,0,0,0.5);">{{ $sectionLiveCount }}+ LIVE {{ strtoupper($activeGender) }} DROPS</span>
        </div>
      </div>

      <div class="col-lg-4 text-center">
        <p class="promise-header-eyebrow">THE {{ strtoupper($brand['name']) }} STANDARD</p>
        <h2 class="promise-main-title">{{ strtoupper($brand['tagline']) }}.</h2>
        <p class="promise-body-text">Every {{ $brand['name'] }} ({{ $brand['domain'] }}) {{ $activeGender }} capsule across {{ $categories->count() }} active collections is milled from pre-shrunk 220–400 GSM combed cotton. Limited batch drops—zero compromise on fabric weight.</p>

        <div class="promise-icon-grid mb-4">
          <div>
            <div class="promise-icon-box"><i class="fa-solid fa-weight-hanging"></i></div>
            <p class="promise-icon-label">240–400 GSM FABRIC</p>
          </div>
          <div>
            <div class="promise-icon-box"><i class="fa-solid fa-scissors"></i></div>
            <p class="promise-icon-label">BOXY STUDIO CUTS</p>
          </div>
          <div>
            <div class="promise-icon-box"><i class="fa-solid fa-certificate"></i></div>
            <p class="promise-icon-label">SERIALIZED DROP TAG</p>
          </div>
          <div>
            <div class="promise-icon-box"><i class="fa-solid fa-ban"></i></div>
            <p class="promise-icon-label">NO MASS RESTOCKS</p>
          </div>
        </div>

        <a href="{{ route('shop') }}" class="btn btn-gold btn-sm px-4 font-label py-2">
          <i class="fa-solid fa-bolt me-2"></i>SHOP {{ strtoupper($activeGender) }} DROPS
        </a>
      </div>

      <div class="col-lg-3">
        <div class="certificate-card-frame text-center p-4" style="border-radius: 14px;">
          <img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }} — {{ $brand['full_name'] }} Logo" class="brand-logo-img mb-2" style="max-height: 82px; border-radius: 50%;">
          <h4 style="font-size: 0.88rem; letter-spacing: 0.15em; color: #f8fafc;">AUTHENTIC DROP PASS</h4>
          <p class="small mb-3" style="font-size:0.78rem; color: #cbd5e1; line-height: 1.55;">Every limited-edition {{ $brand['name'] }} capsule piece ships with a numbered {{ $brand['name'] }} Drop Tag &amp; care card.</p>
          <button class="btn btn-sm w-100 font-label" style="font-size:0.7rem; color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.65); background: rgba(56, 189, 248, 0.1); font-weight: 700; padding: 0.55rem 0.75rem; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#dropTagSampleModal">
            <i class="fa-solid fa-certificate me-1"></i>VIEW DROP TAG SAMPLE
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Drop Tag Sample Modal -->
<div class="modal fade" id="dropTagSampleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-white text-center p-4" style="background: #0f172a; border: 1px solid rgba(56, 189, 248, 0.45); border-radius: 16px; box-shadow: 0 24px 60px rgba(0, 0, 0, 0.7);">
      <div class="certificate-card-frame p-4" style="border-radius: 12px;">
        <img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }} Crest" style="height: 68px; border-radius: 50%;" class="mb-2">
        <h4 class="font-display mb-2" style="color: #38bdf8; font-size: 1.15rem; letter-spacing: 0.14em;">{{ strtoupper($brand['name']) }} DROP PASS</h4>
        <p class="small mb-3" style="color: #cbd5e1; font-size: 0.84rem;">Verifies heavyweight combed cotton grade and limited batch numbering.</p>
        <div class="py-3 my-3 text-start small" style="border-top: 1px solid rgba(56, 189, 248, 0.35); border-bottom: 1px solid rgba(56, 189, 248, 0.35);">
          <div class="d-flex justify-content-between align-items-center mb-2 gap-3">
            <span style="color: #cbd5e1; font-weight: 500;">Batch Code:</span>
            <span class="fw-bold font-monospace" style="color: #38bdf8;">{{ $featuredSample?->sku ?? (strtoupper($brand['name']) . '-DROP01-042') }}</span>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-2 gap-3">
            <span style="color: #cbd5e1; font-weight: 500;">Featured Drop:</span>
            <span class="fw-semibold text-end" style="color: #f8fafc;">{{ \Illuminate\Support\Str::limit($featuredSample?->name ?? ($brand['name'] . ' Studio Capsule'), 32) }}</span>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-2 gap-3">
            <span style="color: #cbd5e1; font-weight: 500;">Fabric Spec:</span>
            <span class="fw-semibold text-end" style="color: #f8fafc;">{{ $featuredSample?->material ?: '240 GSM Combed Cotton' }}</span>
          </div>
          <div class="d-flex justify-content-between align-items-center gap-3">
            <span style="color: #cbd5e1; font-weight: 500;">Drop Status:</span>
            <span class="fw-bold text-end" style="color: #34d399;">VERIFIED {{ strtoupper($activeGender) }} EDITION</span>
          </div>
        </div>
        <p class="small fst-italic mb-0" style="color: #e2e8f0; font-size: 0.8rem;">Authenticated by {{ $brand['name'] }} • {{ $brand['full_name'] }} ({{ $brand['domain'] }})</p>
      </div>
      <div class="mt-3">
        <button type="button" class="btn btn-sm px-4 rounded-pill fw-semibold" style="background: rgba(148, 163, 184, 0.16); color: #f8fafc; border: 1px solid rgba(148, 163, 184, 0.45);" data-bs-dismiss="modal">Close Preview</button>
      </div>
    </div>
  </div>
</div>

<!-- Combo Drop Packs Section (100% Dynamic from Admin Drop Packs) -->
@if(isset($packages) && $packages->isNotEmpty())
<section id="packages" class="packages-section jyc-light-packages pt-5 pb-5">
  <div class="container">
    <div class="jyc-section-head mb-4">
      <div>
        <span class="font-label small fw-bold text-primary d-block mb-1" style="letter-spacing:0.12em;">BUNDLE &amp; SAVE · {{ $packages->count() }} LIVE</span>
        <h2 class="jyc-section-title">CURATED {{ strtoupper($activeGender) }} DROP PACKS</h2>
      </div>
      <a href="{{ route('drop-packs') }}" class="jyc-view-all-pill">View All Packs</a>
    </div>

    <div class="home-pkg-slider-container position-relative px-md-4">
      <button class="home-pkg-arrow prev-btn" id="homePkgPrevBtn" aria-label="Previous Pack"><i class="fa-solid fa-chevron-left"></i></button>
      <button class="home-pkg-arrow next-btn" id="homePkgNextBtn" aria-label="Next Pack"><i class="fa-solid fa-chevron-right"></i></button>

      <div class="home-pkg-track-wrapper">
        <div class="home-pkg-track" id="homePkgTrack">
          @foreach($packages as $package)
            @php
              $fallbackPack = $isWomen ? 'images/women_hero_studio.jpg' : 'images/hero_studio_2.jpg';
              $imageSrc = $package->image
                  ? (str_starts_with($package->image, 'http') || str_starts_with($package->image, '/') || str_starts_with($package->image, 'images/')
                      ? asset($package->image)
                      : asset('/' . ltrim($package->image, '/')))
                  : asset($fallbackPack);
            @endphp

            <div class="package-card-slide">
              <div class="package-card h-100 d-flex flex-column">
                <div class="package-card-media" style="height:240px; overflow:hidden;">
                  <img src="{{ $imageSrc }}" alt="{{ $package->name }}" style="width:100%; height:100%; object-fit:cover; object-position:top center;">
                </div>
                <div class="package-card-body d-flex flex-column flex-grow-1">
                  <p class="package-card-title text-uppercase fw-bold text-gold mb-1">{{ $package->name }}</p>
                  @if($package->description)
                    <p class="small text-secondary mb-2" style="font-size:0.78rem; line-height:1.45;">{{ \Illuminate\Support\Str::limit($package->description, 75) }}</p>
                  @endif
                  <p class="package-price-tag fw-bold">₹{{ number_format($package->price, 0) }}</p>

                  @if($package->features && is_array($package->features) && count($package->features) > 0)
                    <ul class="package-feature-list mb-4 text-start">
                      @foreach($package->features as $feat)
                        <li><i class="fa-solid fa-check text-gold me-2"></i>{{ $feat }}</li>
                      @endforeach
                    </ul>
                  @endif

                  <div class="mt-auto d-grid gap-2">
                    <form action="{{ route('cart.add-package') }}" method="POST">
                      @csrf
                      <input type="hidden" name="package_id" value="{{ $package->id }}">
                      <button type="submit" class="btn btn-gold w-100">ADD PACK TO BAG</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="home-pkg-dots text-center mt-3" id="homePkgDots"></div>
    </div>
  </div>
</section>
@endif

<!-- Trust Banner -->
<div class="trust-strip-banner">
  <div class="container">
    <div class="row g-3">
      <div class="col-6 col-md-3">
        <div class="trust-item-col">
          <i class="fa-solid fa-truck-fast"></i>
          <span>FREE SHIPPING<small>ABOVE ₹{{ number_format((float)\App\Models\Setting::getVal('shipping_rate_limit', 1999), 0) }} INDIA-WIDE</small></span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="trust-item-col">
          <i class="fa-solid fa-lock"></i>
          <span>SECURE CHECKOUT<small>UPI · CARDS · COD</small></span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="trust-item-col">
          <i class="fa-solid fa-rotate-left"></i>
          <span>7-DAY SIZE SWAP<small>HASSLE-FREE EXCHANGE</small></span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="trust-item-col">
          <i class="fa-solid fa-bolt"></i>
          <span>FAST DISPATCH<small>3-5 DAYS DELIVERY</small></span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Street Lookbook & Reviews -->
<section id="gallery" class="gallery-testimonials-section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-7">
        <div class="section-title-wrapper text-start mb-4">
          <span class="motif text-gold">⚡</span>
          <h2 class="text-gold-light" style="font-size:1.8rem;">STREET LOOKBOOK, REAL FITS</h2>
        </div>
        <div class="gallery-grid-6">
          @forelse($homeGalleries ?? collect() as $gItem)
            @php
              $gRaw = $gItem->image_path ?? 'images/cat_tees.jpg';
              $gSrc = (str_starts_with($gRaw, 'http') || str_starts_with($gRaw, '/storage/') || str_starts_with($gRaw, '/uploads/') || str_starts_with($gRaw, 'images/')) ? asset($gRaw) : asset('storage/' . ltrim($gRaw, '/'));
            @endphp
            <a href="{{ route('gallery') }}" class="gallery-thumb-item d-block text-decoration-none">
              <img src="{{ $gSrc }}" alt="{{ $gItem->title ?? ($brand['name'] . ' Street Look') }}">
              @if($gItem->is_video)
                <div class="video-play-btn"><i class="fa-solid fa-circle-play"></i></div>
              @endif
            </a>
          @empty
            @foreach($categories->take(6) as $catItem)
              <a href="{{ route('category.show', $catItem->slug) }}" class="gallery-thumb-item d-block text-decoration-none">
                <img src="{{ $catItem->image ? asset($catItem->image) : asset('images/cat_tees.jpg') }}" alt="{{ $catItem->name }}">
              </a>
            @endforeach
          @endforelse
        </div>
        <div class="text-center text-lg-start mt-4">
          <a href="{{ route('gallery') }}" class="btn btn-gold btn-sm">EXPLORE LOOKBOOK</a>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="section-title-wrapper text-start mb-4">
          <h2 class="text-gold-light" style="font-size:1.4rem;">WHAT THE CREW SAYS</h2>
        </div>
        @forelse($homeReviews ?? collect() as $rev)
          <div class="testimonial-card-box mb-3">
            <div class="testimonial-stars">
              @for($s = 1; $s <= 5; $s++)
                <i class="fa-{{ $s <= ($rev->rating ?? 5) ? 'solid' : 'regular' }} fa-star"></i>
              @endfor
            </div>
            <p class="testimonial-quote">"{{ $rev->comment }}"</p>
            <p class="testimonial-author">— {{ $rev->customer->name ?? 'Verified Crew Member' }}@if($rev->product) · {{ $rev->product->name }}@endif</p>
          </div>
        @empty
          <div class="testimonial-card-box">
            <div class="testimonial-stars">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p class="testimonial-quote">{{ $isWomen ? '"The sculpted ribbed baby tee and wide parachute cargo from ' . $brand['name'] . ' fit effortless right out of the bag. Soft cotton, zero shrinkage."' : '"The 240 GSM acid-wash tee and Cuban shirt from ' . $brand['name'] . ' fit clean out of the box. Zero shrinkage after washes and the drop-shoulder drape hits different."' }}</p>
            <p class="testimonial-author">— Verified {{ $brand['name'] }} {{ ucfirst($activeGender) }} Crew</p>
          </div>
        @endforelse
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
(function(){
  // 1. Hero Banner Carousel
  const slider  = document.getElementById('heroBannerSlider');
  const slides  = document.querySelectorAll('.hero-banner-slide');
  const dots    = document.querySelectorAll('.hero-banner-dot');
  const track   = document.getElementById('heroBannerTrack');
  const counter = document.getElementById('heroSlideCounter');
  if (slides.length && track) {
    let current = 0;
    let timer = null;
    let isPaused = false;
    const totalStr = String(slides.length).padStart(2, '0');

    function updateCounter() {
      if (counter) {
        counter.textContent = String(current + 1).padStart(2, '0') + ' / ' + totalStr;
      }
    }

    function goTo(idx) {
      const prev = current;
      current = (idx + slides.length) % slides.length;
      if (prev === current) return;

      slides[prev].classList.remove('active');
      if (dots[prev]) dots[prev].classList.remove('active');

      slides[current].classList.add('active');
      if (dots[current]) dots[current].classList.add('active');
      updateCounter();
    }

    function autoPlay() {
      clearInterval(timer);
      if (slides.length <= 1 || isPaused) return;
      timer = setInterval(() => goTo(current + 1), 5500);
    }
    function resetTimer() { clearInterval(timer); autoPlay(); }

    const nextBtn = document.getElementById('heroBannerNext');
    const prevBtn = document.getElementById('heroBannerPrev');
    if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); resetTimer(); });
    if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); resetTimer(); });
    dots.forEach(d => d.addEventListener('click', () => { goTo(+d.dataset.idx); resetTimer(); }));

    if (slider) {
      slider.addEventListener('mouseenter', () => { isPaused = true; clearInterval(timer); });
      slider.addEventListener('mouseleave', () => { isPaused = false; autoPlay(); });

      let touchStartX = 0;
      slider.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
      slider.addEventListener('touchend', (e) => {
        const diff = touchStartX - e.changedTouches[0].screenX;
        if (Math.abs(diff) > 45) {
          goTo(diff > 0 ? current + 1 : current - 1);
          resetTimer();
        }
      }, { passive: true });
    }

    updateCounter();
    autoPlay();
  }

  // 2. Interactive Featured Spotlight Product Switcher & Size Picker
  const spotData = @json($spotlightJson ?? []);
  if (spotData.length) {
    let sIdx = 0;
    let selectedSize = (spotData[0].sizes && spotData[0].sizes[0]) ? spotData[0].sizes[0] : 'L';
    const spotImg = document.getElementById('spotImg');
    const spotCategory = document.getElementById('spotCategory');
    const spotTitleLink = document.getElementById('spotTitleLink');
    const spotPrice = document.getElementById('spotPrice');
    const spotSizeGroup = document.getElementById('spotSizeGroup');
    const spotSelectedSize = document.getElementById('spotSelectedSize');
    const spotDetailsLink = document.getElementById('spotDetailsLink');
    const spotAddBtn = document.getElementById('spotAddToCartBtn');

    function renderSpotlight(idx) {
      sIdx = (idx + spotData.length) % spotData.length;
      const item = spotData[sIdx];
      if (!item) return;
      if (spotImg) { spotImg.src = item.img; spotImg.alt = item.name; }
      if (spotCategory) spotCategory.textContent = item.category;
      if (spotTitleLink) { spotTitleLink.textContent = item.name; spotTitleLink.href = item.url; }
      if (spotPrice) spotPrice.textContent = item.price;
      if (spotDetailsLink) spotDetailsLink.href = item.url;

      const sizes = (item.sizes && item.sizes.length) ? item.sizes : ['S', 'M', 'L', 'XL'];
      selectedSize = sizes[0];
      if (spotSelectedSize) spotSelectedSize.textContent = selectedSize;
      if (spotSizeGroup) {
        spotSizeGroup.innerHTML = '';
        sizes.forEach((sz, i) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'jyc-spotlight-size-btn' + (i === 0 ? ' active' : '');
          btn.dataset.size = sz;
          btn.textContent = sz;
          btn.addEventListener('click', () => {
            selectedSize = sz;
            if (spotSelectedSize) spotSelectedSize.textContent = sz;
            spotSizeGroup.querySelectorAll('.jyc-spotlight-size-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
          });
          spotSizeGroup.appendChild(btn);
        });
      }
    }

    document.getElementById('spotPrevBtn')?.addEventListener('click', () => renderSpotlight(sIdx - 1));
    document.getElementById('spotNextBtn')?.addEventListener('click', () => renderSpotlight(sIdx + 1));

    spotSizeGroup?.querySelectorAll('.jyc-spotlight-size-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        selectedSize = btn.dataset.size;
        if (spotSelectedSize) spotSelectedSize.textContent = selectedSize;
        spotSizeGroup.querySelectorAll('.jyc-spotlight-size-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
      });
    });

    spotAddBtn?.addEventListener('click', () => {
      const item = spotData[sIdx];
      if (item && typeof addToBag === 'function') {
        addToBag(item.id, 1, selectedSize, item.color || 'Black');
      }
    });
  }

  // 3. Tabbed Collection Client Filter
  const tabBtns = document.querySelectorAll('#jycCategoryTabs .jyc-tab-btn');
  const tabItems = document.querySelectorAll('#jycTabbedGrid .jyc-tab-item');
  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const filter = btn.dataset.filter;
      tabBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      let shown = 0;
      tabItems.forEach(card => {
        const matches = (filter === 'all' || card.dataset.cat === filter);
        if (matches && (filter !== 'all' || shown < 8)) {
          card.style.display = '';
          shown++;
        } else {
          card.style.display = 'none';
        }
      });
    });
  });
})();

document.addEventListener('DOMContentLoaded', function() {
  const track = document.getElementById('homePkgTrack');
  const cards = document.querySelectorAll('.package-card-slide');
  const prevBtn = document.getElementById('homePkgPrevBtn');
  const nextBtn = document.getElementById('homePkgNextBtn');
  const dotsContainer = document.getElementById('homePkgDots');

  if (track && cards.length > 0) {
    let itemsPerPage = window.innerWidth < 768 ? 1 : (window.innerWidth < 992 ? 2 : 3);
    let currentIndex = 0;
    let maxIndex = Math.max(0, cards.length - itemsPerPage);

    function createDots() {
      if (!dotsContainer) return;
      dotsContainer.innerHTML = '';
      const pagesCount = cards.length - itemsPerPage + 1;
      if (pagesCount <= 1) return;
      for (let i = 0; i < pagesCount; i++) {
        const dot = document.createElement('span');
        dot.className = 'home-pkg-dot' + (i === currentIndex ? ' active' : '');
        dot.addEventListener('click', () => goToSlide(i));
        dotsContainer.appendChild(dot);
      }
    }

    function updateSlider() {
      if (cards[currentIndex]) {
        track.style.transform = `translateX(-${cards[currentIndex].offsetLeft}px)`;
      }
      if (dotsContainer) {
        dotsContainer.querySelectorAll('.home-pkg-dot').forEach((dot, idx) => {
          dot.classList.toggle('active', idx === currentIndex);
        });
      }
      if (prevBtn) prevBtn.style.opacity = currentIndex === 0 ? '0.3' : '1';
      if (nextBtn) nextBtn.style.opacity = currentIndex === maxIndex ? '0.3' : '1';
    }

    function goToSlide(idx) {
      currentIndex = Math.max(0, Math.min(idx, maxIndex));
      updateSlider();
    }

    if (prevBtn) prevBtn.addEventListener('click', () => { if (currentIndex > 0) goToSlide(currentIndex - 1); });
    if (nextBtn) nextBtn.addEventListener('click', () => { if (currentIndex < maxIndex) goToSlide(currentIndex + 1); });

    window.addEventListener('resize', () => {
      const oldItems = itemsPerPage;
      itemsPerPage = window.innerWidth < 768 ? 1 : (window.innerWidth < 992 ? 2 : 3);
      if (oldItems !== itemsPerPage) {
        currentIndex = 0;
        maxIndex = Math.max(0, cards.length - itemsPerPage);
        createDots();
        updateSlider();
      }
    });

    createDots();
    updateSlider();
  }

  // Infinite Scroll Logic for Home Page Products
  if (typeof window.initJycScrollPagination === 'function') {
    window.initJycScrollPagination({
      gridId: 'homeProductGrid',
      sentinelId: 'infiniteScrollSentinel',
      loaderId: 'infiniteLoader',
      hasMore: {{ $initialProducts->hasMorePages() ? 'true' : 'false' }},
      endText: "YOU'VE VIEWED ALL NEW ARRIVALS",
      buildUrl: function(page) {
        return `{{ route('api.products') }}?gender={{ $activeGender }}&section=new_arrivals&page=${page}`;
      }
    });
  }

  // Homepage Video Reels Scroll & Modal Player
  const reelsRail = document.getElementById('jycReelsRail');
  const reelCards = Array.from(document.querySelectorAll('.jyc-reel-card'));
  const prevReelBtn = document.getElementById('jycReelPrevBtn');
  const nextReelBtn = document.getElementById('jycReelNextBtn');

  if (reelsRail) {
    if (prevReelBtn) {
      prevReelBtn.addEventListener('click', () => reelsRail.scrollBy({ left: -340, behavior: 'smooth' }));
    }
    if (nextReelBtn) {
      nextReelBtn.addEventListener('click', () => reelsRail.scrollBy({ left: 340, behavior: 'smooth' }));
    }

    reelCards.forEach(card => {
      const vid = card.querySelector('video.jyc-reel-video');
      if (!vid) return;
      card.addEventListener('mouseenter', () => { vid.play().catch(() => {}); });
      card.addEventListener('mouseleave', () => { vid.pause(); });
    });

    if ('IntersectionObserver' in window) {
      const obs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          const vid = entry.target.querySelector('video.jyc-reel-video');
          if (!vid) return;
          if (entry.isIntersecting && entry.intersectionRatio >= 0.65) {
            vid.play().catch(() => {});
          } else {
            vid.pause();
          }
        });
      }, { root: reelsRail, threshold: [0.65] });
      reelCards.forEach(c => obs.observe(c));
    }
  }

  window.toggleReelInlineMute = function(btn) {
    const card = btn.closest('.jyc-reel-card');
    const vid = card ? card.querySelector('video.jyc-reel-video') : null;
    if (!vid) return;
    vid.muted = !vid.muted;
    btn.innerHTML = vid.muted ? '<i class="fa-solid fa-volume-xmark"></i>' : '<i class="fa-solid fa-volume-high"></i>';
    if (vid.paused) vid.play().catch(() => {});
  };

  let activeReelIdx = 0;
  const reelModalEl = document.getElementById('jycReelModal');
  const reelModalPlayerHost = document.getElementById('jycReelModalPlayerHost');

  function renderReelIntoModal(idx) {
    if (!reelCards.length || !reelModalPlayerHost) return;
    activeReelIdx = ((idx % reelCards.length) + reelCards.length) % reelCards.length;
    const card = reelCards[activeReelIdx];
    const isDirect = card.dataset.reelDirect === '1';
    const src = card.dataset.reelSrc || '';
    const poster = card.dataset.reelPoster || '';

    reelCards.forEach(c => {
      const v = c.querySelector('video.jyc-reel-video');
      if (v && !v.paused) v.pause();
    });

    if (isDirect && src) {
      reelModalPlayerHost.innerHTML = `<video src="${src}" poster="${poster}" controls autoplay playsinline loop class="w-100 h-100" style="object-fit: cover;"></video>`;
    } else if (src && (src.includes('youtube.com/embed/') || src.includes('instagram.com/'))) {
      reelModalPlayerHost.innerHTML = `<iframe src="${src}" class="w-100 h-100 border-0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>`;
    } else {
      reelModalPlayerHost.innerHTML = `<img src="${poster}" alt="" class="w-100 h-100" style="object-fit: cover;">`;
    }

    const tEl = document.getElementById('jycReelModalTitle');
    const cEl = document.getElementById('jycReelModalCaption');
    if (tEl) tEl.textContent = card.dataset.reelTitle || '';
    if (cEl) cEl.textContent = card.dataset.reelCaption || '';

    const pWrap = document.getElementById('jycReelModalProductWrap');
    const pName = card.dataset.productName || '';
    const pUrl = card.dataset.productUrl || '';
    if (pWrap && pName && pUrl) {
      pWrap.classList.remove('d-none');
      document.getElementById('jycReelModalProdName').textContent = pName;
      document.getElementById('jycReelModalProdPrice').textContent = card.dataset.productPrice || '';
      document.getElementById('jycReelModalProdUrl').href = pUrl;
    } else if (pWrap) {
      pWrap.classList.add('d-none');
    }
  }

  window.openJycReelModal = function(idx) {
    if (!reelModalEl) return;
    renderReelIntoModal(idx);
    bootstrap.Modal.getOrCreateInstance(reelModalEl).show();
  };

  window.stepJycReelModal = function(delta) {
    renderReelIntoModal(activeReelIdx + delta);
  };

  if (reelModalEl) {
    reelModalEl.addEventListener('hidden.bs.modal', () => {
      if (reelModalPlayerHost) reelModalPlayerHost.innerHTML = '';
    });
  }
});
</script>
@endpush

@push('styles')
<style>
  .home-pkg-slider-container { width: 100%; overflow: hidden; }
  .home-pkg-track-wrapper { overflow: hidden; width: 100%; padding: 1.5rem 0.5rem; }
  .home-pkg-track {
      display: flex !important;
      flex-direction: row !important;
      flex-wrap: nowrap !important;
      align-items: stretch !important;
      justify-content: flex-start !important;
      gap: 1.5rem !important;
      transition: transform 0.45s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
  }
  .package-card-slide { width: calc(33.333% - 1rem); flex-shrink: 0; }
  .home-pkg-arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: rgba(9, 9, 11, 0.85);
      border: 1px solid rgba(56, 189, 248, 0.4);
      color: var(--gold);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 10;
      cursor: pointer;
      transition: all 0.3s ease;
  }
  .home-pkg-arrow:hover { background: var(--gold); color: #000000; }
  .home-pkg-arrow.prev-btn { left: -10px; }
  .home-pkg-arrow.next-btn { right: -10px; }
  .home-pkg-dots { display: flex; justify-content: center; gap: 0.6rem; margin-top: 1rem; }
  .home-pkg-dot {
      display: inline-block;
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: transparent;
      border: 1px solid rgba(255, 255, 255, 0.5);
      cursor: pointer;
      transition: all 0.25s ease;
  }
  .home-pkg-dot.active { background: var(--gold); border-color: var(--gold); width: 22px; border-radius: 10px; }
  @media (max-width: 991.98px) { .package-card-slide { width: calc(50% - 0.75rem); } }
  @media (max-width: 767.98px) {
      .package-card-slide { width: 100%; }
      .home-pkg-arrow { width: 34px; height: 34px; font-size: 0.85rem; }
      .home-pkg-arrow.prev-btn { left: 2px; }
      .home-pkg-arrow.next-btn { right: 2px; }
  }
</style>
@endpush
