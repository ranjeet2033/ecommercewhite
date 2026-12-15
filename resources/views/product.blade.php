@extends('layouts.app')

@php
  $activeGender = $currentGender ?? \App\Support\StoreGender::current();
  $pageTitle = isset($searchQuery)
      ? 'Search Results — ' . $brand['name']
      : (isset($category) ? $category->name . ' — ' . $brand['name'] . ' ' . ucfirst($activeGender) . ' Streetwear' : ucfirst($activeGender) . ' Streetwear Collection — ' . $brand['name']);
  $heading = isset($searchQuery)
      ? strtoupper($searchQuery)
      : (isset($category) ? strtoupper($category->name) : strtoupper($activeGender) . ' STREETWEAR VAULT');
  $subtitle = (isset($category) && $category->description)
      ? $category->description
      : ($activeGender === 'women' ? '220–380 GSM Baby Tees, Boxy Hoodies & Wide Parachute Cargos.' : '240+ GSM Heavyweight · Drop-Shoulder Fits · Built for Gen-Z.');
@endphp

@section('title', $pageTitle)
@section('meta_description', $activeGender === 'women' ? 'Shop Gen-Z women baby tees, boxy tees, cropped hoodies, and wide-leg parachute cargos at ' . $brand['name'] . '.' : 'Shop Gen-Z men oversized t-shirts, Cuban collar shirts, heavyweight hoodies, and parachute cargos at ' . $brand['name'] . '.')
@section('meta_keywords', 'genz shirts, oversized tees, boys streetwear, hoodies, baggy cargos, ' . strtolower($brand['name']))

@section('content')
<div class="plp-page">

  <!-- Breadcrumb -->
  <div class="plp-breadcrumb">
    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
    <span class="plp-bc-sep">/</span>
    <span>{{ isset($searchQuery) ? 'Search Results' : ($category->name ?? 'Collection') }}</span>
  </div>

  <!-- Page Header -->
  <div class="plp-header">
    <div class="plp-header-deco">
      <span class="plp-deco-line"></span>
      <i class="fa-solid fa-bolt plp-deco-icon"></i>
      <span class="plp-deco-line"></span>
    </div>
    <h1 class="plp-page-title">{{ $heading }}</h1>
    <p class="plp-page-subtitle">{{ $subtitle }}</p>
    @if(isset($filterCategories) && $filterCategories->isNotEmpty())
      <div class="plp-cat-pills mt-3">
        <a href="{{ route('shop') }}" class="btn btn-sm {{ !isset($category) ? 'btn-dark' : 'btn-outline-secondary' }}">ALL DROPS</a>
        @foreach($filterCategories as $fCat)
          <a href="{{ route('category.show', $fCat->slug) }}" class="btn btn-sm {{ (isset($category) && $category->id === $fCat->id) ? 'btn-dark' : 'btn-outline-secondary' }}">{{ strtoupper($fCat->name) }}</a>
        @endforeach
      </div>
    @endif
  </div>

  @php
    $activeFiltersCount = 0;
    if (request()->filled('price')) $activeFiltersCount++;
    $activeFiltersCount += is_array(request('colors')) ? count(request('colors')) : 0;
    $activeFiltersCount += is_array(request('fabrics')) ? count(request('fabrics')) : 0;
    $activeFiltersCount += is_array(request('occasions')) ? count(request('occasions')) : 0;
    $activeFiltersCount += is_array(request('sizes')) ? count(request('sizes')) : 0;
  @endphp

  <!-- Filter & Sort Bar + Drawer aligned inside Container -->
  <div class="container pt-2">
    <div class="plp-filter-bar px-0">
      <button type="button" class="plp-filter-btn" id="filterToggleBtn">
        <i class="fa-solid fa-sliders"></i>
        <span>FILTER</span>
        @if($activeFiltersCount > 0)
          <span class="badge rounded-pill bg-primary text-white ms-1" style="font-size: 0.65rem;">{{ $activeFiltersCount }}</span>
        @endif
      </button>
      <div class="position-relative flex-grow-1 flex-md-grow-0">
        <select class="plp-filter-btn w-100" id="sortSelect" onchange="applySorting(this.value)" style="appearance: none; -webkit-appearance: none; padding-right: 2.2rem; cursor: pointer;">
          <option value="">SORT BY</option>
          <option value="price_low_high" {{ request('sort_by') === 'price_low_high' ? 'selected' : '' }}>PRICE: LOW TO HIGH</option>
          <option value="price_high_low" {{ request('sort_by') === 'price_high_low' ? 'selected' : '' }}>PRICE: HIGH TO LOW</option>
          <option value="newest" {{ request('sort_by') === 'newest' ? 'selected' : '' }}>NEW DROPS</option>
          <option value="popular" {{ request('sort_by') === 'popular' ? 'selected' : '' }}>MOST HYPED</option>
        </select>
        <i class="fa-solid fa-chevron-down text-primary" style="position: absolute; right: 0.9rem; top: 50%; transform: translateY(-50%); pointer-events: none; font-size: 0.72rem;"></i>
      </div>
    </div>

    @if($activeFiltersCount > 0)
      <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <span class="small fw-semibold text-secondary" style="font-size: 0.72rem;">Active:</span>
        @if(request()->filled('price'))
          <span class="badge rounded-pill bg-dark text-white px-3 py-1" style="font-size: 0.7rem;">{{ str_replace('_', '–', request('price')) }}</span>
        @endif
        @foreach((array) request('colors', []) as $ac)
          <span class="badge rounded-pill bg-dark text-white px-3 py-1" style="font-size: 0.7rem;">{{ $ac }}</span>
        @endforeach
        @foreach((array) request('fabrics', []) as $af)
          <span class="badge rounded-pill bg-dark text-white px-3 py-1" style="font-size: 0.7rem;">{{ $af }}</span>
        @endforeach
        @foreach((array) request('occasions', []) as $ao)
          <span class="badge rounded-pill bg-dark text-white px-3 py-1" style="font-size: 0.7rem;">{{ $ao }}</span>
        @endforeach
        @foreach((array) request('sizes', []) as $as)
          <span class="badge rounded-pill bg-dark text-white px-3 py-1" style="font-size: 0.7rem;">Size {{ $as }}</span>
        @endforeach
        <a href="{{ url()->current() }}" class="small fw-semibold text-primary text-decoration-underline ms-1" style="font-size: 0.74rem;">Clear All</a>
      </div>
    @endif

    <div class="plp-filter-backdrop" id="filterBackdrop"></div>

    <!-- Responsive Filter Drawer (Inline on Desktop, Clean Bottom Sheet on Mobile) -->
    <form id="filterDrawer" method="GET" action="{{ url()->current() }}" class="plp-filter-drawer {{ $activeFiltersCount > 0 ? 'desktop-open' : '' }}">
      <input type="hidden" name="sort_by" id="sortByInput" value="{{ request('sort_by') }}">
      @if(request()->filled('q'))
        <input type="hidden" name="q" value="{{ request('q') }}">
      @endif

      <div class="plp-sheet-handle d-md-none"></div>

      <div class="plp-sheet-header d-flex justify-content-between align-items-center w-100 pb-2 mb-3 border-bottom" style="border-color: #e2e8f0 !important;">
        <span class="fw-bold small text-uppercase d-flex align-items-center gap-2" style="color: #0b0f19; letter-spacing: 0.06em; font-family: var(--font-label);">
          <i class="fa-solid fa-sliders text-primary"></i> Filters
        </span>
        <div class="d-flex align-items-center gap-3">
          <a href="{{ url()->current() }}" class="small fw-semibold text-primary text-decoration-none" style="font-size: 0.78rem;">Reset All</a>
          <button type="button" id="filterCloseBtn" class="btn btn-sm btn-light border rounded-circle p-0 d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" aria-label="Close Filters">
            <i class="fa-solid fa-xmark" style="font-size: 0.8rem;"></i>
          </button>
        </div>
      </div>

      @php
        $colorHexMap = [
          'Black' => '#111111', 'White' => '#f8fafc', 'Charcoal' => '#3f3f46',
          'Olive' => '#556b2f', 'Navy' => '#1e3a8a', 'Sage' => '#84a98c',
          'Volt' => '#38bdf8', 'Rust' => '#c2410c', 'Sky' => '#38bdf8',
          'Beige' => '#d6c7b2', 'Grey' => '#6b7280', 'Gray' => '#6b7280',
          'Blue' => '#2563eb', 'Green' => '#15803d', 'Red' => '#dc2626',
          'Brown' => '#78350f', 'Cream' => '#fef3c7', 'Sand' => '#d6c7b2',
          'Cherry' => '#dc2626', 'Blush' => '#f9a8d4',
        ];
        $dynamicColors = (isset($colors) && count($colors) > 0) ? $colors : array_keys($colorHexMap);
        $dynamicFabrics = (isset($fabrics) && count($fabrics) > 0) ? $fabrics : ['240 GSM Cotton', 'French Terry', 'Linen', 'Denim', 'Ripstop'];
        $dynamicOccasions = (isset($occasions) && count($occasions) > 0) ? $occasions : ['Street', 'Campus', 'Party', 'Casual'];
        $dynamicSizes = (isset($sizes) && count($sizes) > 0) ? $sizes : ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $priceOptions = [
          '' => 'All Prices',
          'under_1000' => 'Under ₹1,000',
          '1000_2000' => '₹1,000 – ₹2,000',
          '2000_3500' => '₹2,000 – ₹3,500',
          'above_3500' => '₹3,500+',
        ];
      @endphp

      <div class="row g-3 w-100 m-0">
        <!-- Price Range -->
        <div class="col-12 col-md-4 col-lg-3 plp-filter-section">
          <p class="plp-filter-label">PRICE RANGE</p>
          <div class="plp-chip-grid">
            @foreach($priceOptions as $pVal => $pLabel)
              @php $isPriceActive = ((string) request('price', '') === (string) $pVal); @endphp
              <label class="plp-filter-chip {{ $isPriceActive ? 'is-active' : '' }}">
                <input type="radio" name="price" value="{{ $pVal }}" {{ $isPriceActive ? 'checked' : '' }} onchange="handleFilterChipChange(this)">
                <span>{{ $pLabel }}</span>
              </label>
            @endforeach
          </div>
        </div>

        <!-- Colorway Pills -->
        <div class="col-12 col-md-4 col-lg-3 plp-filter-section">
          <p class="plp-filter-label">COLORWAY</p>
          <div class="plp-chip-grid">
            @foreach($dynamicColors as $cName)
              @php
                $cHex = $colorHexMap[$cName] ?? '#64748b';
                $isColorActive = is_array(request('colors')) && in_array($cName, request('colors'));
              @endphp
              <label class="plp-filter-chip {{ $isColorActive ? 'is-active' : '' }}">
                <input type="checkbox" name="colors[]" value="{{ $cName }}" {{ $isColorActive ? 'checked' : '' }} onchange="handleFilterChipChange(this)">
                <span class="plp-color-dot" style="background-color: {{ $cHex }};"></span>
                <span>{{ $cName }}</span>
              </label>
            @endforeach
          </div>
        </div>

        <!-- Fabric -->
        <div class="col-12 col-md-4 col-lg-2 plp-filter-section">
          <p class="plp-filter-label">FABRIC</p>
          <div class="plp-chip-grid">
            @foreach($dynamicFabrics as $fab)
              @php $isFabActive = is_array(request('fabrics')) && in_array($fab, request('fabrics')); @endphp
              <label class="plp-filter-chip {{ $isFabActive ? 'is-active' : '' }}">
                <input type="checkbox" name="fabrics[]" value="{{ $fab }}" {{ $isFabActive ? 'checked' : '' }} onchange="handleFilterChipChange(this)">
                <span>{{ $fab }}</span>
              </label>
            @endforeach
          </div>
        </div>

        <!-- Vibe / Scene -->
        <div class="col-12 col-md-6 col-lg-2 plp-filter-section">
          <p class="plp-filter-label">VIBE / SCENE</p>
          <div class="plp-chip-grid">
            @foreach($dynamicOccasions as $occ)
              @php $isOccActive = is_array(request('occasions')) && in_array($occ, request('occasions')); @endphp
              <label class="plp-filter-chip {{ $isOccActive ? 'is-active' : '' }}">
                <input type="checkbox" name="occasions[]" value="{{ $occ }}" {{ $isOccActive ? 'checked' : '' }} onchange="handleFilterChipChange(this)">
                <span>{{ $occ }}</span>
              </label>
            @endforeach
          </div>
        </div>

        <!-- Size -->
        <div class="col-12 col-md-6 col-lg-2 plp-filter-section">
          <p class="plp-filter-label">SIZE</p>
          <div class="plp-chip-grid">
            @foreach($dynamicSizes as $sz)
              @php $isSzActive = is_array(request('sizes')) && in_array($sz, request('sizes')); @endphp
              <label class="plp-filter-chip plp-size-chip {{ $isSzActive ? 'is-active' : '' }}">
                <input type="checkbox" name="sizes[]" value="{{ $sz }}" {{ $isSzActive ? 'checked' : '' }} onchange="handleFilterChipChange(this)">
                <span>{{ $sz }}</span>
              </label>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Sticky Mobile Apply Bar -->
      <div class="plp-sheet-footer d-md-none">
        <a href="{{ url()->current() }}" class="btn btn-outline-secondary rounded-pill fw-semibold flex-fill">Reset</a>
        <button type="submit" class="btn btn-dark rounded-pill fw-bold flex-fill">Apply Filters</button>
      </div>
    </form>
  </div>

  <!-- Product Grid -->
  <div class="container pb-5">
    <div class="row g-2 g-md-4" id="plpProductGrid">
      @forelse ($products as $product)
        @include('partials.product_card', ['product' => $product])
      @empty
        <div class="col-12 text-center py-5">
          <div class="p-4 p-md-5 rounded-4 mx-auto" style="max-width: 460px; background: #f8fafc; border: 1px solid #e2e8f0;">
            <i class="fa-solid fa-shirt fs-2 mb-3 text-secondary"></i>
            <p class="fw-semibold mb-1" style="color: #0b0f19;">No streetwear fits found matching your filter.</p>
            <p class="small text-secondary mb-3">Try clearing filters or browsing all ready-to-wear {{ $brand['name'] }} drops.</p>
            <a href="{{ url()->current() }}" class="jyc-btn-dark py-2 px-4">RESET FILTERS</a>
          </div>
        </div>
      @endforelse
    </div>

    @include('partials.scroll_sentinel', [
      'paginator' => $products,
      'sentinelId' => 'plpScrollSentinel',
      'loaderId' => 'plpScrollLoader',
      'loadingText' => 'LOADING MORE DROPS...',
      'endText' => "YOU'VE VIEWED ALL DROPS IN THIS VIEW",
    ])
  </div>

</div>
@endsection

@push('scripts')
<script>
const filterBtn = document.getElementById('filterToggleBtn');
const filterCloseBtn = document.getElementById('filterCloseBtn');
const filterDrawer = document.getElementById('filterDrawer');
const filterBackdrop = document.getElementById('filterBackdrop');

function setFilterSheetState(isOpen) {
  if (!filterDrawer) return;
  filterDrawer.classList.toggle('open', isOpen);
  if (filterBackdrop) filterBackdrop.classList.toggle('open', isOpen);
  if (window.innerWidth < 768) {
    document.body.style.overflow = isOpen ? 'hidden' : '';
  }
}

if (filterBtn && filterDrawer) {
  filterBtn.addEventListener('click', function() {
    setFilterSheetState(!filterDrawer.classList.contains('open'));
  });
}
if (filterCloseBtn) {
  filterCloseBtn.addEventListener('click', function() { setFilterSheetState(false); });
}
if (filterBackdrop) {
  filterBackdrop.addEventListener('click', function() { setFilterSheetState(false); });
}

function handleFilterChipChange(input) {
  if (input && input.type === 'radio') {
    document.querySelectorAll('input[name="' + input.name + '"]').forEach(function(r) {
      r.closest('.plp-filter-chip')?.classList.remove('is-active');
    });
  }
  input?.closest('.plp-filter-chip')?.classList.toggle('is-active', Boolean(input.checked));
  if (window.innerWidth >= 768) {
    submitFilterForm();
  }
}

function submitFilterForm() {
    document.getElementById('filterDrawer').submit();
}

function applySorting(val) {
    document.getElementById('sortByInput').value = val;
    submitFilterForm();
}

document.addEventListener('DOMContentLoaded', function() {
  if (typeof window.initJycScrollPagination === 'function') {
    window.initJycScrollPagination({
      gridId: 'plpProductGrid',
      sentinelId: 'plpScrollSentinel',
      loaderId: 'plpScrollLoader',
      hasMore: {{ (method_exists($products, 'hasMorePages') && $products->hasMorePages()) ? 'true' : 'false' }},
      endText: "YOU'VE VIEWED ALL DROPS IN THIS VIEW",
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
