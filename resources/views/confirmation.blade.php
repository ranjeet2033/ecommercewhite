@extends('layouts.app')

@section('title', 'Order Confirmed — ' . $brand['name'])
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="confirm-wrap d-flex align-items-center py-5" style="background-color: #ffffff; color: #0b0f19; min-height: 80vh;">
  <div class="container" style="max-width: 540px;">
    
    <div class="text-center mb-4">
      <a href="{{ route('home') }}">
        <img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }} — {{ $brand['full_name'] }}" class="brand-logo-img mb-2" style="max-height: 84px; object-fit: contain; border-radius: 50%;">
      </a>
    </div>

    <div class="text-center mb-5">
      <div class="confirm-check mb-3 mx-auto" style="width: 76px; height: 76px; border-radius: 50%; background: #0b0f19; border: 2px solid #2563eb; display: flex; align-items: center; justify-content: center; color: #38bdf8; font-size: 2.2rem; box-shadow: 0 10px 25px rgba(37, 99, 235, 0.2);">
        <i class="fa-solid fa-bolt"></i>
      </div>
      <h2 class="font-display mb-2" style="font-size: 2.2rem; color: #0b0f19; font-weight: 800; letter-spacing: 0.02em;">DROP LOCKED IN ⚡</h2>
      <p class="text-dark mb-0" style="font-size: 1rem;">Thanks for shopping at {{ $brand['name'] }} ({{ $brand['domain'] }}).</p>
      <p class="small text-secondary mt-1">Your order is confirmed and queued for quality check &amp; express dispatch.</p>
    </div>

    <div class="p-4 rounded-4 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0; box-shadow: 0 12px 30px rgba(15,23,42,0.06);">
      <div class="d-flex justify-content-between py-2.5 border-bottom small">
        <span class="text-secondary">Order ID</span>
        <strong class="text-primary" style="letter-spacing: 0.05em;">{{ $order->order_number }}</strong>
      </div>
      
      <div class="d-flex justify-content-between py-2.5 border-bottom small">
        <span class="text-secondary">Payment</span>
        @if ($order->payment_status === 'paid')
          <span class="badge bg-success bg-opacity-10 text-success border border-success px-2.5 py-1" style="font-size:0.68rem;"><i class="fa-solid fa-circle-check me-1"></i>PAID</span>
        @else
          <span class="badge bg-warning bg-opacity-25 text-dark border border-warning px-2.5 py-1" style="font-size:0.68rem;"><i class="fa-solid fa-clock me-1"></i>CASH ON DELIVERY</span>
        @endif
      </div>

      <div class="d-flex justify-content-between py-2.5 border-bottom small">
        <span class="text-secondary">Estimated Delivery</span>
        <span class="text-dark fw-bold">{{ $order->created_at->addDays(3)->format('d') }}–{{ $order->created_at->addDays(5)->format('d M') }}</span>
      </div>

      <div class="d-flex justify-content-between py-2.5 small">
        <span class="text-secondary">Order Total</span>
        <strong class="text-dark" style="font-size: 1.1rem;">₹{{ number_format($order->total, 0) }}</strong>
      </div>
    </div>

    <div class="p-4 rounded-4 text-start mb-4" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
      <h6 class="font-display mb-3 text-center" style="font-size:0.85rem; letter-spacing:0.1em; color: #0b0f19;"><i class="fa-solid fa-bell text-primary me-2"></i>DISPATCH NOTIFICATION</h6>
      <div class="d-flex align-items-start gap-2 small">
        <span class="badge bg-success bg-opacity-10 text-success border border-success" style="font-size:0.6rem; padding: 0.25rem 0.5rem;">EMAIL</span>
        <div class="text-secondary">
          <strong class="text-dark" style="font-size:0.75rem;">{{ $brand['name'] }} Order Confirmation</strong><br>
          Receipt sent to <span class="text-primary fw-semibold">{{ $order->customer->email ?? 'customer' }}</span>.
        </div>
      </div>
    </div>

    <div class="d-flex gap-3 mb-4">
      <a href="{{ route('tracking', ['number' => $order->tracking_number ?: '']) }}" class="jyc-btn-dark flex-fill text-center py-3" style="font-size:0.82rem;">TRACK ORDER</a>
      <a href="{{ route('home') }}" class="jyc-btn-outline-dark flex-fill text-center py-3" style="font-size:0.82rem;">KEEP SHOPPING</a>
    </div>

    @php $storeWhatsapp = \App\Support\Brand::whatsapp(); @endphp
    <div class="text-center">
      <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $storeWhatsapp) }}?text={{ urlencode('Hi ' . $brand['name'] . ', please send WhatsApp updates for Order #' . $order->order_number) }}" target="_blank" class="btn btn-whatsapp w-100 py-3 small font-label fw-bold">
        <i class="fa-brands fa-whatsapp fs-5 me-2"></i> GET WHATSAPP DROP UPDATES
      </a>
    </div>

  </div>
</div>
@endsection

@push('styles')
<style>
  .confirm-wrap .py-2.5 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
</style>
@endpush
