@extends('layouts.app')

@section('title', 'Streetwear Lookbook — ' . $brand['name'])
@section('meta_description', 'Explore fits styled in ' . $brand['name'] . ' oversized tees, Cuban collar shirts, boxy hoodies, and parachute cargos.')
@section('meta_keywords', 'streetwear lookbook, fashion gallery, oversized tee fits, ' . strtolower($brand['name']) . ' lookbook')

@section('content')
<div class="plp-page">

  <!-- Breadcrumb -->
  <div class="plp-breadcrumb">
    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
    <span class="plp-bc-sep">/</span>
    <span>Lookbook</span>
  </div>

  <!-- Page Header -->
  <div class="plp-header">
    <div class="plp-header-deco">
      <span class="plp-deco-line"></span>
      <i class="fa-solid fa-bolt plp-deco-icon"></i>
      <span class="plp-deco-line"></span>
    </div>
    <h1 class="plp-page-title">STREET LOOKBOOK</h1>
    <p class="plp-page-subtitle">Real Fits. Zero Cap. Styled by the {{ $brand['name'] }} Crew.</p>
  </div>

  <!-- Filter Tabs -->
  <div class="gallery-tab-bar justify-content-center mb-4">
    <button class="gallery-tab active" data-filter="all">ALL FITS</button>
    @foreach(($galleryCategories ?? $galleries->pluck('category')->filter()->unique())->reject(fn($c) => strtolower($c) === 'video') as $gCat)
      <button class="gallery-tab" data-filter="{{ strtolower($gCat) }}">{{ strtoupper(str_replace('-', ' ', $gCat)) }}</button>
    @endforeach
    @if(($hasGalleryVideos ?? false) || $galleries->where('is_video', true)->isNotEmpty() || $galleries->contains('category', 'video'))
      <button class="gallery-tab" data-filter="video"><i class="fa-solid fa-play me-1"></i>REELS</button>
    @endif
  </div>

  <!-- Gallery Grid inside Studio Container -->
  <div class="container pb-4">
    <div class="gallery-dark-grid" id="galleryScrollGrid">
      @if($galleries->isNotEmpty())
        @include('partials.gallery_items', ['galleries' => $galleries])
      @else
        <div class="col-12 text-center py-5 text-muted">
          <p class="font-label">No lookbook fits uploaded yet.</p>
        </div>
      @endif
    </div>

    @include('partials.scroll_sentinel', [
      'paginator' => $galleries,
      'sentinelId' => 'galleryScrollSentinel',
      'loaderId' => 'galleryScrollLoader',
      'loadingText' => 'LOADING MORE LOOKS...',
      'endText' => "YOU'VE VIEWED THE FULL LOOKBOOK",
    ])
  </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabs = document.querySelectorAll('.gallery-tab');
  let activeFilter = 'all';

  function applyGalleryLayout() {
    const items = document.querySelectorAll('#galleryScrollGrid .gallery-dark-item');
    items.forEach(item => {
      const itemCat = (item.getAttribute('data-cat') || '').toLowerCase().trim();
      const isVideo = item.getAttribute('data-is-video') === '1' || itemCat === 'video';

      let matchesFilter = false;
      if (activeFilter === 'all') {
        matchesFilter = true;
      } else if (activeFilter === 'video') {
        matchesFilter = isVideo || itemCat === 'video';
      } else {
        matchesFilter = (itemCat === activeFilter);
      }

      item.style.display = matchesFilter ? 'block' : 'none';
    });
  }

  let galleryPager = { loadMore: function(){}, hasMore: function(){ return false; } };
  if (typeof window.initJycScrollPagination === 'function') {
    galleryPager = window.initJycScrollPagination({
      gridId: 'galleryScrollGrid',
      sentinelId: 'galleryScrollSentinel',
      loaderId: 'galleryScrollLoader',
      hasMore: {{ (method_exists($galleries, 'hasMorePages') && $galleries->hasMorePages()) ? 'true' : 'false' }},
      endText: "YOU'VE VIEWED THE FULL LOOKBOOK",
      buildUrl: function(page) {
        const params = new URLSearchParams(window.location.search);
        params.set('page', page);
        params.set('ajax', '1');
        return `${window.location.pathname}?${params.toString()}`;
      },
      onAppended: applyGalleryLayout
    });
  }

  tabs.forEach(tab => {
    tab.addEventListener('click', function(e) {
      e.preventDefault();
      tabs.forEach(t => t.classList.remove('active'));
      this.classList.add('active');
      activeFilter = (this.getAttribute('data-filter') || 'all').toLowerCase().trim();
      applyGalleryLayout();
      if (galleryPager.hasMore()) galleryPager.loadMore();
    });
  });

  applyGalleryLayout();
});
</script>
@endpush
