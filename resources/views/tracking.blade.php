@extends('layouts.app')

@section('title', 'Track Your Drop — ' . $brand['name'])
@section('meta_description', 'Track your ' . $brand['name'] . ' order in real time.')

@section('content')
<div class="tracking-wrap py-5" style="background-color: #ffffff; color: #0b0f19; min-height: 75vh;">
  <div class="container" style="max-width:760px;">
    
    @if (!$trackingNumber)
      <div class="text-center mb-5">
        <span class="badge bg-dark text-white font-label px-3 py-2 mb-2" style="letter-spacing: 0.14em;">LIVE LOGISTICS</span>
        <h2 class="font-display mb-2" style="font-size: 2.2rem; color: #0b0f19; font-weight: 800; letter-spacing: 0.02em;">TRACK YOUR DROP</h2>
        <p class="text-secondary">Enter your tracking number below to see live courier checkpoints.</p>
      </div>

      <div class="p-4 p-md-5 rounded-4 mb-4" style="background:#f8fafc; border:1px solid #e2e8f0; box-shadow: 0 12px 30px rgba(15,23,42,0.06);">
        <form action="{{ route('tracking') }}" method="GET" class="row g-3">
          <div class="col-md-9">
            <input type="text" name="number" class="form-control text-center py-3" placeholder="Enter Tracking Number (e.g. SR8493029193)" required style="font-size:1.05rem; border:1px solid #cbd5e1 !important; background: #ffffff !important; color: #0b0f19 !important; width: 100%; border-radius: 8px; outline: none;">
          </div>
          <div class="col-md-3">
            <button type="submit" class="jyc-btn-dark w-100 h-100 py-3">TRACK</button>
          </div>
        </form>
      </div>
    @else
      <div class="text-center mb-5">
        <h2 class="font-display mb-2" style="font-size: 2.2rem; color: #0b0f19; font-weight: 800;">YOUR DROP IS EN ROUTE</h2>
        <p class="text-secondary">TRACKING NUMBER: <strong class="text-primary">{{ $trackingNumber }}</strong> &nbsp;•&nbsp; Courier: <strong class="text-dark">{{ $trackingData['courier_name'] ?? 'Shiprocket Express' }}</strong></p>
      </div>

      @if ($order)
        @php
          $stagesMapping = [
              'pending' => ['label' => 'Order Placed', 'icon' => 'fa-clipboard-list', 'desc' => 'Order recorded in the vault.'],
              'confirmed' => ['label' => 'Confirmed', 'icon' => 'fa-circle-check', 'desc' => $brand['name'] . ' dispatch team confirmed your order.'],
              'processing' => ['label' => 'Prepping Fit', 'icon' => 'fa-gears', 'desc' => 'Picking size, colorway, and drop packaging.'],
              'quality_check' => ['label' => 'GSM & QC Check', 'icon' => 'fa-square-poll-horizontal', 'desc' => 'Passed fabric, stitch, and print inspection.'],
              'packed' => ['label' => 'Packed', 'icon' => 'fa-box-open', 'desc' => 'Sealed in matte ' . $brand['name'] . ' zip pouch with drop stickers.'],
              'shipped' => ['label' => 'Shipped 🚚', 'icon' => 'fa-truck-fast', 'desc' => 'Handed over to Shiprocket Express courier.'],
              'out_for_delivery' => ['label' => 'Out for Delivery', 'icon' => 'fa-house-chimney-window', 'desc' => 'Rider is out with your parcel today.'],
              'delivered' => ['label' => 'Delivered ⚡', 'icon' => 'fa-bolt', 'desc' => 'Delivered! Tag ' . $brand['domain'] . ' in your fit check.']
          ];
          $statusSequenceList = ['pending', 'confirmed', 'processing', 'quality_check', 'packed', 'shipped', 'out_for_delivery', 'delivered'];
          $currentOrderState = $order->status === 'new' ? 'pending' : $order->status;
          $currentSequenceIndex = array_search($currentOrderState, $statusSequenceList);
          if ($currentSequenceIndex === false) $currentSequenceIndex = 0;

          $mappedCompletionTimes = [];
          foreach ($statusSequenceList as $seqIndex => $statusKey) {
              $logMatch = $order->statusLogs->where('status', $statusKey)->first();
              if ($logMatch) {
                  $mappedCompletionTimes[$statusKey] = $logMatch->created_at;
              } elseif ($seqIndex <= $currentSequenceIndex) {
                  $mappedCompletionTimes[$statusKey] = ($statusKey === 'pending') ? $order->created_at : $order->updated_at;
              } else {
                  $mappedCompletionTimes[$statusKey] = null;
              }
          }
        @endphp

        <div class="p-4 border rounded-4 mb-5" style="background: #f8fafc; border-color: #e2e8f0 !important; box-shadow: 0 12px 30px rgba(15,23,42,0.05);">
          <h5 class="font-display border-bottom pb-2 mb-4" style="font-weight:700; color: #0b0f19;">
              <i class="fa-solid fa-bolt text-primary me-2"></i>{{ strtoupper($brand['name']) }} ORDER TIMELINE
          </h5>
          <div class="premium-stepper-timeline">
              @foreach ($statusSequenceList as $seqIndex => $statusKey)
                  @php
                      $stageInfo = $stagesMapping[$statusKey];
                      $completedAt = $mappedCompletionTimes[$statusKey];
                      $isCompleted = !is_null($completedAt);
                      $isActive = ($statusKey === $currentOrderState);
                  @endphp
                  <div class="timeline-step-row {{ $isCompleted ? 'completed' : '' }} {{ $isActive ? 'active' : '' }}">
                      <div class="timeline-step-bubble">
                          @if ($isCompleted)<i class="fa-solid fa-check"></i>@else<i class="fa-solid {{ $stageInfo['icon'] }}"></i>@endif
                      </div>
                      <div class="timeline-step-content-card">
                          <div class="d-flex justify-content-between align-items-baseline flex-wrap gap-1">
                              <strong class="timeline-step-title">{{ $stageInfo['label'] }}</strong>
                              @if ($isCompleted)
                                  <span class="timeline-step-time">{{ $completedAt->format('d M Y, h:i A') }}</span>
                              @else
                                  <span class="timeline-step-time-pending text-muted" style="font-size:0.65rem;">Pending...</span>
                              @endif
                          </div>
                          <p class="timeline-step-desc">{{ $stageInfo['desc'] }}</p>
                      </div>
                  </div>
              @endforeach
          </div>
        </div>
      @endif

      <h5 class="font-display text-gold mb-3 px-1"><i class="fa-solid fa-truck-ramp-box text-gold me-2"></i>COURIER TRANSIT LOGS</h5>
      <div class="track-timeline mb-5">
        @if (isset($trackingData['tracking_history']) && count($trackingData['tracking_history']) > 0)
          @foreach (array_reverse($trackingData['tracking_history']) as $activity)
            <div class="track-item done">
              <div class="track-dot"><i class="fa-solid fa-check"></i></div>
              <div class="track-card bg-black-soft border border-secondary border-opacity-25 rounded p-3 text-ivory">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                  <div>
                    <strong class="text-gold">{{ strtoupper($activity['activity']) }}</strong>
                    <p class="small text-muted mb-1">{{ $activity['details'] }}</p>
                    <span class="badge bg-secondary bg-opacity-20 text-muted small" style="color:var(--gold-light) !important;"><i class="fa-solid fa-location-dot me-1"></i>{{ $activity['location'] }}</span>
                  </div>
                  <span class="track-time small text-muted">{{ date('d M, h:i A', strtotime($activity['date'])) }}</span>
                </div>
              </div>
            </div>
          @endforeach
        @else
          <div class="text-center py-5 rounded" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(56,189,248,0.15);">
            <i class="fa-solid fa-hourglass-start text-gold display-5 mb-3"></i>
            <p class="text-muted">Shipment scheduled. Waiting for Shiprocket pickup scan.</p>
          </div>
        @endif
      </div>

      @php $storeWhatsapp = \App\Models\Setting::getVal('store_whatsapp', '919131551183'); @endphp
      <div class="d-flex gap-3 flex-wrap">
        <a href="{{ route('tracking') }}" class="btn btn-outline-gold flex-fill text-center py-3">TRACK ANOTHER ORDER</a>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $storeWhatsapp) }}" target="_blank" class="btn btn-whatsapp flex-fill justify-content-center py-3"><i class="fa-brands fa-whatsapp fs-5 me-1"></i> NEED HELP? HIT US UP</a>
      </div>
    @endif
  </div>
</div>
@endsection

@push('styles')
<style>
  .tracking-wrap .text-muted { color: rgba(244, 244, 245, 0.6) !important; }
  .tracking-wrap .track-card { background: #111827 !important; border-color: rgba(56, 189, 248, 0.2) !important; }
  .premium-stepper-timeline { display: flex; flex-direction: column; position: relative; padding-left: 20px; margin-top: 1.5rem; }
  .premium-stepper-timeline::before { content: ''; position: absolute; top: 10px; left: 31px; width: 2px; height: calc(100% - 20px); background: rgba(255,255,255,0.06); z-index: 1; }
  .timeline-step-row { display: flex; gap: 1.5rem; position: relative; z-index: 2; margin-bottom: 1.5rem; }
  .timeline-step-row:last-child { margin-bottom: 0; }
  .timeline-step-bubble { width: 24px; height: 24px; border-radius: 50%; background: #162032; border: 1px solid rgba(255,255,255,0.15); color: rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center; font-size: 0.7rem; flex-shrink: 0; }
  .timeline-step-row.completed .timeline-step-bubble { background: var(--gold-dark); border-color: var(--gold); color: #000; }
  .timeline-step-row.active .timeline-step-bubble { background: var(--gold); border-color: var(--gold); color: #000; box-shadow: 0 0 12px var(--gold); transform: scale(1.1); }
  .timeline-step-content-card { background: rgba(255,255,255,0.01); border: 1px solid rgba(255,255,255,0.05); padding: 0.85rem 1.1rem; border-radius: 6px; flex-grow: 1; }
  .timeline-step-row.completed .timeline-step-content-card { background: rgba(56,189,248,0.02); border-color: rgba(56,189,248,0.12); }
  .timeline-step-row.active .timeline-step-content-card { background: rgba(56,189,248,0.05); border-color: rgba(56,189,248,0.3); }
  .timeline-step-title { font-family: var(--font-label); font-size: 0.82rem; color: rgba(255,255,255,0.65); text-transform: uppercase; }
  .timeline-step-row.completed .timeline-step-title, .timeline-step-row.active .timeline-step-title { color: var(--gold-light); }
  .timeline-step-time { font-size: 0.72rem; color: var(--gold); }
  .timeline-step-desc { font-size: 0.78rem; color: rgba(244,244,245,0.5); margin: 0.3rem 0 0; }
</style>
@endpush
