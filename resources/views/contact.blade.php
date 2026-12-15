@extends('layouts.app')

@section('title', 'Contact Us — ' . $brand['name'] . ' • ' . $brand['full_name'] . ' Support')
@section('meta_description', 'Hit up ' . $brand['name'] . ' for sizing questions, drop pack info, order tracking, and creator collabs.')
@section('meta_keywords', 'contact ' . strtolower($brand['name']) . ', streetwear support, sizing help, drop pack inquiry')

@section('content')
<div class="plp-page">

  <!-- Breadcrumb -->
  <div class="plp-breadcrumb">
    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
    <span class="plp-bc-sep">/</span>
    <span>Contact Us</span>
  </div>

  <!-- Page Header -->
  <div class="plp-header">
    <div class="plp-header-deco">
      <span class="plp-deco-line"></span>
      <i class="fa-solid fa-headset plp-deco-icon"></i>
      <span class="plp-deco-line"></span>
    </div>
    <h1 class="plp-page-title">HIT US UP</h1>
    <p class="plp-page-subtitle">Sizing questions, drop packs, or order help — we reply fast.</p>
  </div>

  <div class="contact-dark-layout">
    <div class="contact-dark-left">
      @php
        $storePhone = \App\Support\Brand::phone();
        $storeEmail = \App\Support\Brand::email();
        $storeWhatsapp = \App\Support\Brand::whatsapp();
        $businessHours = \App\Support\Brand::businessHours();
      @endphp

      <div class="contact-dark-card">
        <h3 class="contact-dark-card-title"><i class="fa-solid fa-bolt me-2 text-gold"></i>CREW SUPPORT</h3>
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fa-brands fa-whatsapp"></i></div>
          <div>
            <p class="contact-info-label">WhatsApp Drop Desk</p>
            <p class="contact-info-value">+{{ preg_replace('/[^0-9]/', '', $storeWhatsapp) }}</p>
            <p class="contact-info-sub">{{ $businessHours }}</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fa-solid fa-phone"></i></div>
          <div>
            <p class="contact-info-label">Phone</p>
            <p class="contact-info-value">{{ $storePhone }}</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fa-solid fa-envelope"></i></div>
          <div>
            <p class="contact-info-label">Email</p>
            <p class="contact-info-value">{{ $storeEmail }}</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fa-solid fa-truck-fast"></i></div>
          <div>
            <p class="contact-info-label">Shipping</p>
            <p class="contact-info-value">Free Express Above ₹{{ number_format((float)\App\Models\Setting::getVal('shipping_rate_limit', 1999), 0) }}</p>
            <p class="contact-info-sub">25,000+ Pincodes Covered</p>
          </div>
        </div>
      </div>

      <div class="contact-dark-card" style="margin-top:0.75rem;">
        <h3 class="contact-dark-card-title"><i class="fa-solid fa-location-dot me-2 text-gold"></i>POP-UP STUDIOS</h3>
        <div class="contact-boutique-item">
          <p class="contact-boutique-name">Bengaluru Drop Lab</p>
          <p class="contact-boutique-addr">100 Feet Road, Indiranagar, Bengaluru – 560038</p>
        </div>
        <div class="contact-boutique-item">
          <p class="contact-boutique-name">Mumbai Street Pop-Up</p>
          <p class="contact-boutique-addr">Chapel Road, Bandra West, Mumbai – 400050</p>
        </div>
        <div class="contact-boutique-item">
          <p class="contact-boutique-name">Raipur Dispatch Hub</p>
          <p class="contact-boutique-addr">1st Floor, GK-1, New Raipur, Chhattisgarh – 492001</p>
        </div>
      </div>
    </div>

    <div class="contact-dark-right">
      <div class="dark-form-wrap" style="padding:0;">
        <div class="dark-form-header">
          <i class="fa-solid fa-paper-plane dark-form-icon"></i>
          <h3 class="dark-form-title">DROP US A MESSAGE</h3>
          <p class="dark-form-subtitle">Questions about tee sizing, shirt fits, drop packs, or tracking? We respond within 24 hours.</p>
        </div>

        @if (session('success'))
          <div class="alert alert-success mx-4 my-2 text-gold border-gold" style="background: rgba(56, 189, 248, 0.1);">
            <i class="fa-solid fa-circle-check text-gold me-2"></i> {{ session('success') }}
          </div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger mx-4 my-2 text-danger border-danger" style="background: rgba(220, 53, 69, 0.1);">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('contact.submit') }}" method="POST" class="dark-form-grid" style="padding: 1.5rem;">
          @csrf
          <div class="dark-form-group">
            <label class="dark-label">Your Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="dark-input" placeholder="e.g. Aarav Mehta" required value="{{ old('name') }}">
          </div>
          <div class="dark-form-group">
            <label class="dark-label">Phone Number</label>
            <input type="tel" name="phone" class="dark-input" placeholder="+91 98765 43210" value="{{ old('phone') }}">
          </div>
          <div class="dark-form-group">
            <label class="dark-label">Email Address <span class="text-danger">*</span></label>
            <input type="email" name="email" class="dark-input" placeholder="you@example.com" required value="{{ old('email') }}">
          </div>
          <div class="dark-form-group">
            <label class="dark-label">Subject <span class="text-danger">*</span></label>
            <select name="subject" class="dark-input dark-select" required>
              <option value="Tee / Shirt Sizing Help">Tee / Shirt Sizing Help</option>
              <option value="Drop Pack Inquiry">Drop Pack Inquiry</option>
              <option value="Order Tracking">Order Tracking</option>
              <option value="Creator / Campus Collab">Creator / Campus Collab</option>
            </select>
          </div>
          <div class="dark-form-group dark-form-full">
            <label class="dark-label">Your Message <span class="text-danger">*</span></label>
            <textarea name="message" class="dark-input dark-textarea" rows="4" placeholder="Write your message here..." required>{{ old('message') }}</textarea>
          </div>
          <div class="dark-form-full">
            <button type="submit" class="bp-book-btn bp-book-featured" style="font-size:0.75rem;">SEND MESSAGE <i class="fa-solid fa-arrow-right ms-2"></i></button>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>
@endsection
