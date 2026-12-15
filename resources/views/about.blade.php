@extends('layouts.app')

@section('title', 'About Us — ' . $brand['name'] . ' Streetwear Lab')
@section('meta_description', 'Learn about ' . $brand['full_name'] . ' (' . $brand['name'] . ') — ' . $brand['description'])
@section('meta_keywords', 'about ' . strtolower($brand['name']) . ', streetwear brand, 240 gsm streetwear, oversized tee makers')

@section('content')
@php $activeGender = $currentGender ?? \App\Support\StoreGender::current(); @endphp
<div class="plp-page">

  <!-- Breadcrumb -->
  <div class="plp-breadcrumb">
    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
    <span class="plp-bc-sep">/</span>
    <span>About Us</span>
  </div>

  <!-- Story Split -->
  <div class="dark-split-hero reverse">
    <div class="dark-split-container">
      <div class="dark-split-content">
        <span class="dark-split-label text-gold"><i class="fa-solid fa-bolt me-1"></i> NEW-WAVE GEN-Z {{ strtoupper($activeGender) }} STREETWEAR</span>
        <h1 class="dark-split-title">{!! nl2br(e(\App\Support\Brand::page('about_headline', "BUILT FOR\nHEAVYWEIGHT FITS\n& STREET CULTURE"))) !!}</h1>
        <p class="dark-split-text">{{ \App\Support\Brand::page('about_story_p1', 'Welcome to ' . $brand['name'] . ' (' . ucfirst($activeGender) . ' Studio) — ' . $brand['description']) }}</p>
        <p class="dark-split-text" style="margin-top:0.75rem;">{{ \App\Support\Brand::page('about_story_p2', $activeGender === 'women' ? 'We engineer sculpted 220 GSM baby tees, oversized washes, cropped fleece hoodies, and wide-leg parachute cargos with zero shrinkage.' : 'We engineer 240–400 GSM boxy tees, Cuban collar shirts, heavyweight hoodies, and utility cargos with zero shrinkage and sharp street silhouettes.') }}</p>
      </div>
      <div class="dark-split-img-wrap">
        <div class="dark-split-img rounded-4 overflow-hidden shadow-sm border" style="border-color: #e2e8f0 !important;">
          <img src="{{ asset($activeGender === 'women' ? 'images/women_hero_studio.jpg' : 'images/hero_studio_2.jpg') }}" alt="{{ $brand['name'] }} • {{ ucfirst($activeGender) }} Studio" style="width:100%; height:100%; object-fit:cover; object-position:top center;">
        </div>
      </div>
    </div>
  </div>

  <!-- Stats Row -->
  <div class="about-stats-row">
    <div class="about-stat-item">
      <span class="about-stat-number">240+</span>
      <span class="about-stat-label">GSM Combed Cotton</span>
    </div>
    <div class="about-stat-item">
      <span class="about-stat-number">{{ $productCount ?? 24 }}+</span>
      <span class="about-stat-label">Live Studio Drops</span>
    </div>
    <div class="about-stat-item">
      <span class="about-stat-number">{{ $categoryCount ?? 4 }}</span>
      <span class="about-stat-label">Streetwear Capsules</span>
    </div>
    <div class="about-stat-item">
      <span class="about-stat-number">{{ $packCount ?? 3 }}</span>
      <span class="about-stat-label">Curated Drop Packs</span>
    </div>
  </div>

  <!-- 4 Pillars -->
  <div class="dark-section-title">
    <span class="plp-deco-line" style="max-width:80px;"></span>
    <span class="dark-section-label">OUR PILLARS</span>
    <span class="plp-deco-line" style="max-width:80px;"></span>
  </div>

  <div class="dark-steps-grid">
    <div class="dark-step-card">
      <div class="dark-step-icon"><i class="fa-solid fa-layer-group"></i></div>
      <h3 class="dark-step-title">Heavyweight Fabric</h3>
      <p class="dark-step-text">240 GSM tees, 400 GSM French terry hoodies, and breathable poplin &amp; linen-blend shirts.</p>
    </div>
    <div class="dark-step-card">
      <div class="dark-step-icon"><i class="fa-solid fa-tag"></i></div>
      <h3 class="dark-step-title">Fair Drop Pricing</h3>
      <p class="dark-step-text">Mill-to-wardrobe pricing made for students and young creators — zero luxury markups.</p>
    </div>
    <div class="dark-step-card">
      <div class="dark-step-icon"><i class="fa-solid fa-bolt"></i></div>
      <h3 class="dark-step-title">Boxy Gen-Z Cuts</h3>
      <p class="dark-step-text">Engineered drop shoulders, wide sleeves, and relaxed cargo proportions that drape right.</p>
    </div>
    <div class="dark-step-card">
      <div class="dark-step-icon"><i class="fa-solid fa-truck-fast"></i></div>
      <h3 class="dark-step-title">Pan-India Express</h3>
      <p class="dark-step-text">24-hour dispatch and 7-day hassle-free size swaps across 25,000+ pincodes.</p>
    </div>
  </div>

  @if(isset($featuredDrops) && $featuredDrops->isNotEmpty())
    <div class="dark-section-title mt-5">
      <span class="plp-deco-line" style="max-width:80px;"></span>
      <span class="dark-section-label">LATEST STUDIO DROPS</span>
      <span class="plp-deco-line" style="max-width:80px;"></span>
    </div>
    <div class="container pb-5">
      <div class="row g-3 g-md-4" id="aboutDropsGrid">
        @foreach($featuredDrops as $product)
          @include('partials.product_card', ['product' => $product])
        @endforeach
      </div>
      @include('partials.scroll_sentinel', [
        'paginator' => $featuredDrops,
        'sentinelId' => 'aboutDropsSentinel',
        'loaderId' => 'aboutDropsLoader',
        'loadingText' => 'LOADING MORE DROPS...',
        'endText' => "YOU'VE VIEWED ALL STUDIO DROPS",
      ])
      <div class="text-center mt-3">
        <a href="{{ route('shop') }}" class="jyc-btn-dark px-4 py-2 text-decoration-none">EXPLORE FULL VAULT</a>
      </div>
    </div>
  @endif

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof window.initJycScrollPagination === 'function') {
    window.initJycScrollPagination({
      gridId: 'aboutDropsGrid',
      sentinelId: 'aboutDropsSentinel',
      loaderId: 'aboutDropsLoader',
      hasMore: {{ (isset($featuredDrops) && method_exists($featuredDrops, 'hasMorePages') && $featuredDrops->hasMorePages()) ? 'true' : 'false' }},
      endText: "YOU'VE VIEWED ALL STUDIO DROPS",
      buildUrl: function(page) {
        return `{{ route('api.products') }}?gender={{ $currentGender ?? 'men' }}&per_page=4&page=${page}`;
      }
    });
  }
});
</script>
@endpush
