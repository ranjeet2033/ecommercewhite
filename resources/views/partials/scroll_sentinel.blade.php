@php
  $sentinelId = $sentinelId ?? 'infiniteScrollSentinel';
  $loaderId = $loaderId ?? 'infiniteLoader';
  $loadingText = $loadingText ?? 'LOADING MORE DROPS...';
  $endText = $endText ?? 'YOU\'VE VIEWED ALL DROPS';
@endphp

<div id="{{ $sentinelId }}" class="text-center py-3 my-2">
  @if(isset($paginator) && method_exists($paginator, 'hasMorePages') && $paginator->hasMorePages())
    <div id="{{ $loaderId }}" class="d-none py-2">
      <div class="spinner-border text-primary me-2" role="status" style="width: 1.5rem; height: 1.5rem;"></div>
      <span class="text-secondary small font-label ms-1" style="letter-spacing:0.1em;">{{ $loadingText }}</span>
    </div>
  @elseif(isset($paginator) && $paginator->count() > 0)
    <p class="small font-label fw-bold text-secondary m-0" style="letter-spacing: 0.1em;">{{ $endText }}</p>
  @endif
</div>
