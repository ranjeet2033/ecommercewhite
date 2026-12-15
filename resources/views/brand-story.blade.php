@extends('layouts.app')

@section('title', 'Brand Story — ' . $brand['name'] . ': Streetwear Culture')
@section('meta_description', 'The story of ' . $brand['full_name'] . ' (' . $brand['name'] . ') — ' . $brand['description'])
@section('meta_keywords', strtolower($brand['name']) . ' brand story, streetwear founders, clothing brand story')

@push('styles')
<style>
  .dark-split-hero { padding: 1.5rem 0 !important; }
  @media (min-width: 992px) { .dark-split-hero { padding: 2.5rem 0 !important; } }
  .luxury-timeline { position: relative; max-width: 900px; margin: 2rem auto; padding: 0 1.2rem; }
  .luxury-timeline::before {
    content: ''; position: absolute; top: 0; bottom: 0; left: 18px; width: 2px;
    background: linear-gradient(180deg, var(--gold) 0%, rgba(56, 189, 248, 0.35) 50%, rgba(56, 189, 248, 0.05) 100%);
  }
  @media (min-width: 768px) { .luxury-timeline::before { left: 50%; transform: translateX(-50%); } }
  .timeline-item { position: relative; margin-bottom: 2.2rem; }
  .timeline-item::after { content: ""; display: table; clear: both; }
  .timeline-badge {
    position: absolute; top: 0; left: 2px; width: 32px; height: 32px; border-radius: 50%;
    background: #ffffff; border: 2px solid #0b0f19; color: #0b0f19;
    display: flex; align-items: center; justify-content: center; font-size: 0.85rem; z-index: 10;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12); transition: all 0.3s ease;
  }
  .timeline-item:hover .timeline-badge { transform: scale(1.1); background: #0b0f19; color: #ffffff; }
  @media (min-width: 768px) { .timeline-badge { left: 50%; margin-left: -16px; } }
  .timeline-panel { width: 100%; float: right; padding-left: 40px; position: relative; }
  @media (min-width: 768px) {
    .timeline-panel { width: 45%; float: left; padding-left: 0; padding-right: 25px; text-align: right; }
    .timeline-item.inverted .timeline-panel { float: right; padding-left: 25px; padding-right: 0; text-align: left; }
  }
  .timeline-content {
    background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px;
    padding: 1.2rem 1.4rem; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05); transition: all 0.3s ease;
  }
  .timeline-content:hover { border-color: #0b0f19; transform: translateY(-3px); }
  .timeline-year {
    font-family: var(--font-label); font-size: 0.65rem; color: #2563eb; letter-spacing: 0.12em;
    margin-bottom: 0.4rem; font-weight: 700; text-transform: uppercase; display: inline-block;
    padding: 0.15rem 0.55rem; background: rgba(37, 99, 235, 0.08); border-radius: 999px; border: 1px solid rgba(37, 99, 235, 0.22);
  }
  .timeline-title { font-family: var(--font-label); font-size: 1.05rem; color: #0b0f19; font-weight: 700; margin-bottom: 0.5rem; }
  .timeline-text { font-size: 0.85rem; color: #475569; line-height: 1.6; margin-bottom: 0; }
  .founder-card {
    background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
    padding: 1.8rem 1.2rem; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05); transition: all 0.3s ease; height: 100%;
  }
  .founder-card:hover { border-color: #0b0f19; transform: translateY(-4px); }
  .founder-avatar-wrap {
    width: 70px; height: 70px; border-radius: 50%; background: #f3f5f8;
    border: 2px dashed #cbd5e1; display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1rem; transition: all 0.3s ease;
  }
  .founder-name { font-family: var(--font-label); font-size: 1.15rem; color: #0b0f19; font-weight: 700; margin-bottom: 0.3rem; }
  .founder-role { font-family: var(--font-display); font-size: 0.8rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.1em; }
  .brand-story-quote-banner {
    background: #f8fafc;
    border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;
  }
  .quote-text { font-family: var(--font-display); font-size: clamp(1.3rem, 3.5vw, 2rem); color: #0b0f19; line-height: 1.4; }
  .quote-sub { font-size: 0.9rem; color: #475569; line-height: 1.7; max-width: 650px; margin: 0 auto; }
</style>
@endpush

@section('content')
@php $activeGender = $currentGender ?? \App\Support\StoreGender::current(); @endphp
<div class="plp-page">

  <!-- Breadcrumb -->
  <div class="plp-breadcrumb">
    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
    <span class="plp-bc-sep">/</span>
    <span>Brand Story</span>
  </div>

  <!-- Hero Split -->
  <div class="dark-split-hero reverse">
    <div class="dark-split-container">
      <div class="dark-split-content">
        <span class="dark-split-label text-gold"><i class="fa-solid fa-bolt me-1"></i> HUSTLE &amp; STREET CULTURE • {{ strtoupper($activeGender) }}</span>
        <h1 class="dark-split-title">{!! nl2br(e(\App\Support\Brand::page('story_headline', $brand['name'] . "\n" . strtoupper($brand['tagline']) . '.'))) !!}</h1>
        <p class="dark-split-text" style="font-size:1.1rem; color:#2563eb !important; font-style:italic; line-height: 1.6;">
          “{{ \App\Support\Brand::page('story_quote', 'Every bold label starts with late-night sketches, failed experiments, and people who refuse to quit.') }}”
        </p>
        <p class="dark-split-text">
          {{ \App\Support\Brand::page('story_intro', 'We teamed up to craft heavyweight ' . $activeGender . ' streetwear (' . ($productCount ?? 24) . '+ live ' . ucfirst($activeGender) . ' drops) with honest mill-to-crew pricing.') }}
        </p>
      </div>
      <div class="dark-split-img-wrap">
        <div class="dark-split-img rounded-4 overflow-hidden shadow-sm border" style="border-color:#e2e8f0 !important;">
          <img src="{{ asset($activeGender === 'women' ? 'images/women_cat_tops.jpg' : 'images/hero_studio_1.jpg') }}" alt="{{ $brand['name'] }} {{ ucfirst($activeGender) }} Brand Story" style="width:100%; height:100%; object-fit:cover; object-position:top center;">
        </div>
      </div>
    </div>
  </div>

  <!-- Timeline -->
  <div class="dark-section-title mt-4">
    <span class="plp-deco-line" style="max-width:80px;"></span>
    <span class="dark-section-label">THE JOURNEY</span>
    <span class="plp-deco-line" style="max-width:80px;"></span>
  </div>

  <div class="luxury-timeline">
    @foreach(\App\Support\Brand::timeline() as $tIdx => $chapter)
      <div class="timeline-item {{ $tIdx % 2 === 1 ? 'inverted' : '' }}">
        <div class="timeline-badge"><i class="fa-solid {{ $tIdx % 3 === 0 ? 'fa-bolt' : ($tIdx % 3 === 1 ? 'fa-users' : 'fa-layer-group') }}"></i></div>
        <div class="timeline-panel">
          <div class="timeline-content">
            <span class="timeline-year">{{ $chapter['year'] }}</span>
            <h3 class="timeline-title">{{ $chapter['title'] }}</h3>
            <p class="timeline-text">{{ $chapter['text'] }}</p>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Founders Section -->
  <div class="dark-section-title mt-4">
    <span class="plp-deco-line" style="max-width:80px;"></span>
    <span class="dark-section-label">THE FOUNDING CREW</span>
    <span class="plp-deco-line" style="max-width:80px;"></span>
  </div>

  <div class="container mb-4">
    <div class="row justify-content-center g-4">
      @foreach(\App\Support\Brand::founders() as $founder)
        <div class="col-md-4 col-sm-6">
          <div class="founder-card text-center">
            <div class="founder-avatar-wrap"><i class="fa-solid fa-user-astronaut text-gold" style="font-size: 2.2rem;"></i></div>
            <h3 class="founder-name">{{ $founder['name'] }}</h3>
            <span class="founder-role">{{ $founder['role'] }}</span>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  @if(isset($featuredDrops) && $featuredDrops->isNotEmpty())
    <div class="dark-section-title mt-4">
      <span class="plp-deco-line" style="max-width:80px;"></span>
      <span class="dark-section-label">LIVE SIGNATURE DROPS</span>
      <span class="plp-deco-line" style="max-width:80px;"></span>
    </div>
    <div class="container mb-5">
      <div class="row g-3 g-md-4" id="storyDropsGrid">
        @foreach($featuredDrops as $product)
          @include('partials.product_card', ['product' => $product])
        @endforeach
      </div>
      @include('partials.scroll_sentinel', [
        'paginator' => $featuredDrops,
        'sentinelId' => 'storyDropsSentinel',
        'loaderId' => 'storyDropsLoader',
        'loadingText' => 'LOADING MORE DROPS...',
        'endText' => "YOU'VE VIEWED ALL SIGNATURE DROPS",
      ])
    </div>
  @endif

  <!-- Closing Banner -->
  <div class="brand-story-quote-banner text-center py-4 my-4">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <i class="fa-solid fa-bolt text-gold mb-3" style="font-size: 2.2rem; opacity:0.8;"></i>
          <h2 class="quote-text mb-3">“{{ \App\Support\Brand::page('story_closing_quote', 'Built with obsession for authentic street silhouettes.') }}”</h2>
          <p class="quote-sub mb-4">{{ \App\Support\Brand::page('story_closing_sub', 'Every drop is still designed, tested, and packed with detail. Welcome to ' . $brand['full_name'] . '.') }}</p>
          <a href="{{ route('shop') }}" class="btn btn-outline-gold px-4 py-2"><i class="fa-solid fa-bag-shopping me-2"></i>SHOP LATEST DROPS</a>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof window.initJycScrollPagination === 'function') {
    window.initJycScrollPagination({
      gridId: 'storyDropsGrid',
      sentinelId: 'storyDropsSentinel',
      loaderId: 'storyDropsLoader',
      hasMore: {{ (isset($featuredDrops) && method_exists($featuredDrops, 'hasMorePages') && $featuredDrops->hasMorePages()) ? 'true' : 'false' }},
      endText: "YOU'VE VIEWED ALL SIGNATURE DROPS",
      buildUrl: function(page) {
        return `{{ route('api.products') }}?gender={{ $currentGender ?? 'men' }}&per_page=4&page=${page}`;
      }
    });
  }
});
</script>
@endpush
