@extends('layouts.app')

@section('title', 'Curated Streetwear Drop Packs — ' . $brand['name'])
@section('meta_description', 'Save up to 25% with ' . $brand['name'] . ' curated outfit bundles: Starter Tee Pack, Campus Drip Combo, and Full Vault.')
@section('meta_keywords', 'drop packs, streetwear bundles, oversized tee combo, shirt cargo combo, ' . strtolower($brand['name']))

@section('content')
<div class="bp-page-wrap">
  <div class="container">
    
    <!-- Breadcrumb -->
    <div class="plp-breadcrumb mb-4">
      <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
      <span class="plp-bc-sep">/</span>
      <span>Drop Packs</span>
    </div>

    <!-- Page Header -->
    @php $activeGender = $currentGender ?? \App\Support\StoreGender::current(); @endphp
    <div class="text-center mb-5 mt-2">
      <div class="d-flex justify-content-center align-items-center mb-2">
        <span style="width: 50px; height: 1px; background: linear-gradient(to left, #2563eb, transparent);"></span>
        <i class="fa-solid fa-bolt text-primary px-2" style="font-size: 1.1rem;"></i>
        <span style="width: 50px; height: 1px; background: linear-gradient(to right, #2563eb, transparent);"></span>
      </div>
      <h1 class="font-display mb-1" style="font-size: 2.3rem; letter-spacing: 0.04em; font-weight: 800; color: #0b0f19; text-transform: uppercase;">CURATED {{ strtoupper($activeGender) }} DROP PACKS</h1>
      <p class="text-secondary font-label" style="font-size: 0.88rem; letter-spacing: 0.12em;">Complete {{ ucfirst($activeGender) }} Streetwear Outfits. Bundle Savings.</p>
      <div style="width: 60px; height: 2px; background: #2563eb; margin: 0.8rem auto 0;"></div>
    </div>

    <div class="row g-4 mb-5">
      @forelse($packages as $package)
        @php
          $lower = strtolower($package->name);
          $isFeatured = \Illuminate\Support\Str::contains($lower, ['campus', 'hype', 'essentials', 'duo']);
          $fallbackImg = $activeGender === 'women' ? 'images/women_hero_studio.jpg' : 'images/hero_studio_2.jpg';
          if ($package->image) {
              $imageSrc = (str_starts_with($package->image, 'http') || str_starts_with($package->image, '/') || str_starts_with($package->image, 'images/'))
                  ? asset($package->image)
                  : asset('/' . ltrim($package->image, '/'));
          } else {
              $imageSrc = asset($fallbackImg);
          }
        @endphp
        
        <div class="col-md-6 col-lg-4">
          <div class="bp-card {{ $isFeatured ? 'bp-card-featured' : '' }} h-100 d-flex flex-column">
            @if ($isFeatured)
              <div class="bp-popular-badge">
                <i class="fa-solid fa-bolt me-1" style="font-size:0.6rem;"></i> MOST HYPED
              </div>
            @endif
            <div class="bp-card-img-wrap" style="height: 240px; overflow: hidden;">
              <img src="{{ $imageSrc }}" alt="{{ $package->name }}" class="bp-card-img" style="width: 100%; height: 100%; object-fit: cover; object-position: top center;">
            </div>
            <div class="bp-card-body d-flex flex-column flex-grow-1">
              <div class="bp-card-header">
                <div>
                  <h3 class="bp-card-name">{{ $package->name }}</h3>
                  <p class="bp-card-tagline">{{ \Illuminate\Support\Str::limit($package->description, 60) }}</p>
                </div>
                <p class="bp-card-price">₹{{ number_format($package->price, 0) }}</p>
              </div>
              
              <ul class="bp-feature-list mb-4">
                @if($package->features && is_array($package->features))
                  @foreach($package->features as $feat)
                    <li><i class="fa-solid fa-check text-gold"></i> {{ $feat }}</li>
                  @endforeach
                @else
                  <li><i class="fa-solid fa-check text-gold"></i> 240+ GSM Heavyweight Pieces</li>
                  <li><i class="fa-solid fa-check text-gold"></i> Oversized Boxy Fit</li>
                  <li><i class="fa-solid fa-check text-gold"></i> Free Sticker Pack Included</li>
                @endif
              </ul>

              <div class="mt-auto">
                <form action="{{ route('cart.add-package') }}" method="POST">
                  @csrf
                  <input type="hidden" name="package_id" value="{{ $package->id }}">
                  <button type="submit" class="bp-book-btn {{ $isFeatured ? 'bp-book-featured' : '' }}">
                    <i class="fa-solid fa-bag-shopping me-2"></i> ADD PACK TO BAG
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center py-5 text-muted">
          <p class="font-label">New drop packs dropping soon.</p>
        </div>
      @endforelse
    </div>

    @if(isset($featuredDrops) && $featuredDrops->isNotEmpty())
      <div class="mt-5 pt-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="font-display fw-bold mb-0" style="font-size:1.35rem; color:#0b0f19;">EXPLORE INDIVIDUAL DROPS</h2>
          <a href="{{ route('shop') }}" class="small fw-bold text-decoration-none text-primary">VIEW ALL <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-3 g-md-4" id="dropPacksProductsGrid">
          @foreach($featuredDrops as $product)
            @include('partials.product_card', ['product' => $product])
          @endforeach
        </div>
        @include('partials.scroll_sentinel', [
          'paginator' => $featuredDrops,
          'sentinelId' => 'dropPacksSentinel',
          'loaderId' => 'dropPacksLoader',
          'loadingText' => 'LOADING MORE DROPS...',
          'endText' => "YOU'VE VIEWED ALL INDIVIDUAL DROPS",
        ])
      </div>
    @endif

    <div class="bp-trust-strip mt-5">
      <div class="bp-trust-item"><i class="fa-solid fa-layer-group"></i><span>240–400 GSM Cotton</span></div>
      <div class="bp-trust-item"><i class="fa-solid fa-tags"></i><span>Up to 25% Bundle Savings</span></div>
      <div class="bp-trust-item"><i class="fa-solid fa-rotate-left"></i><span>7-Day Easy Size Swap</span></div>
      <div class="bp-trust-item"><i class="fa-solid fa-truck-fast"></i><span>Free Pan-India Shipping</span></div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof window.initJycScrollPagination === 'function') {
    window.initJycScrollPagination({
      gridId: 'dropPacksProductsGrid',
      sentinelId: 'dropPacksSentinel',
      loaderId: 'dropPacksLoader',
      hasMore: {{ (isset($featuredDrops) && method_exists($featuredDrops, 'hasMorePages') && $featuredDrops->hasMorePages()) ? 'true' : 'false' }},
      endText: "YOU'VE VIEWED ALL INDIVIDUAL DROPS",
      buildUrl: function(page) {
        const params = new URLSearchParams(window.location.search);
        params.set('page', page);
        params.set('ajax', '1');
        return `${window.location.pathname}?${params.toString()}`;
      }
    });
  }
});
</script>
@endpush
