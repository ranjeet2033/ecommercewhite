@extends('layouts.admin')

@section('title', 'White-Label & Store Settings')

@section('content')
@php
  $currLogo = \App\Support\Brand::logo();
  $currFavicon = \App\Support\Brand::favicon();
  $currPrimary = old('brand_primary_color', \App\Support\Brand::primaryColor());
  $currAccent = old('brand_accent_color', \App\Support\Brand::accentColor());
@endphp

<!-- Top Header -->
<div class="jyc-studio-topbar mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <div class="d-flex align-items-center gap-2 mb-1">
      <span class="badge bg-primary text-white rounded-pill px-3 py-1">White-Label SaaS Control</span>
      <span class="admin-hint small">Instant storefront + admin + invoice rebranding</span>
    </div>
    <h4 class="fw-bold mb-0 font-display">Brand Identity &amp; Store Configuration</h4>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-sky btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-1">
      <i class="fas fa-external-link-alt"></i> View Storefront
    </a>
  </div>
</div>

@if (session('success'))
  <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if ($errors->any())
  <div class="admin-alert-danger p-3 mb-4">
    <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</div>
    <ul class="mb-0 ps-4 small">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="row g-4">
    <!-- Left Settings Columns -->
    <div class="col-lg-8">

      <!-- 1. Brand Identity & Theme Colors -->
      <div class="card shadow-sm mb-4">
        <div class="card-header py-3">
          <h5 class="jyc-studio-card-title">
            <span class="jyc-studio-icon-badge"><i class="fas fa-wand-magic-sparkles"></i></span>
            White-Label Brand Identity &amp; Theme
          </h5>
        </div>
        <div class="card-body">
          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label for="brand_name" class="form-label fw-semibold">Short Wordmark / Logo Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="brand_name" name="brand_name" value="{{ old('brand_name', \App\Support\Brand::name()) }}" placeholder="e.g. NOVA, APEX, JYC" required>
              <small class="admin-hint">Shown in header, emails &amp; admin badge.</small>
            </div>
            <div class="col-md-4">
              <label for="brand_full_name" class="form-label fw-semibold">Full Company / Legal Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="brand_full_name" name="brand_full_name" value="{{ old('brand_full_name', \App\Support\Brand::fullName()) }}" placeholder="e.g. Nova Apparel Pvt. Ltd." required>
              <small class="admin-hint">Shown on invoices, legal &amp; copyright.</small>
            </div>
            <div class="col-md-4">
              <label for="brand_domain" class="form-label fw-semibold">Website Domain</label>
              <input type="text" class="form-control" id="brand_domain" name="brand_domain" value="{{ old('brand_domain', \App\Support\Brand::domain()) }}" placeholder="e.g. yourbrand.com">
              <small class="admin-hint">Used across SEO, SERP &amp; pass cards.</small>
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-5">
              <label for="brand_tagline" class="form-label fw-semibold">Brand Tagline / Slogan</label>
              <input type="text" class="form-control" id="brand_tagline" name="brand_tagline" value="{{ old('brand_tagline', \App\Support\Brand::tagline()) }}" placeholder="e.g. Wear Your Style">
            </div>
            <div class="col-md-7">
              <label for="brand_description" class="form-label fw-semibold">Brand Bio / Meta Description</label>
              <input type="text" class="form-control" id="brand_description" name="brand_description" value="{{ old('brand_description', \App\Support\Brand::description()) }}" placeholder="Short summary shown in footer &amp; Google SEO...">
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <div class="admin-subpanel p-3 h-100">
                <label for="brand_logo" class="form-label fw-semibold mb-2">Brand Logo (Header &amp; Invoices)</label>
                <div class="d-flex align-items-center gap-3 mb-2">
                  <img src="{{ $currLogo }}" id="brandLogoPreviewImg" alt="Brand Logo" class="rounded-circle border border-secondary border-opacity-25 bg-white p-1" style="width: 52px; height: 52px; object-fit: contain;">
                  <div class="small admin-hint text-truncate">{{ \App\Support\Brand::logoRaw() }}</div>
                </div>
                <input type="file" class="form-control form-control-sm" id="brand_logo" name="brand_logo" accept="image/*">
              </div>
            </div>
            <div class="col-md-6">
              <div class="admin-subpanel p-3 h-100">
                <label for="brand_favicon" class="form-label fw-semibold mb-2">Browser Favicon (PNG / SVG / ICO)</label>
                <div class="d-flex align-items-center gap-3 mb-2">
                  <img src="{{ $currFavicon }}" id="brandFaviconPreviewImg" alt="Favicon" class="rounded border border-secondary border-opacity-25 bg-white p-1" style="width: 44px; height: 44px; object-fit: contain;">
                  <div class="small admin-hint text-truncate">{{ \App\Support\Brand::faviconRaw() }}</div>
                </div>
                <input type="file" class="form-control form-control-sm" id="brand_favicon" name="brand_favicon" accept=".png,.svg,.ico,.jpg,.jpeg,.webp">
              </div>
            </div>
          </div>

          <div class="admin-subpanel p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <span class="fw-bold small"><i class="fas fa-palette admin-accent-icon me-1"></i> Brand Theme Colors</span>
              <div class="d-flex flex-wrap gap-1">
                <button type="button" class="btn quick-fill-chip wl-palette-btn" data-primary="#2563eb" data-accent="#38bdf8">Royal Cobalt</button>
                <button type="button" class="btn quick-fill-chip wl-palette-btn" data-primary="#111827" data-accent="#6366f1">Monochrome Indigo</button>
                <button type="button" class="btn quick-fill-chip wl-palette-btn" data-primary="#059669" data-accent="#34d399">Emerald Street</button>
                <button type="button" class="btn quick-fill-chip wl-palette-btn" data-primary="#e11d48" data-accent="#fb7185">Crimson Drop</button>
              </div>
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <label for="brand_primary_color" class="form-label small fw-semibold mb-1">Primary Action Color</label>
                <div class="input-group input-group-sm">
                  <input type="color" class="form-control form-control-color" id="brand_primary_picker" value="{{ $currPrimary }}" title="Pick primary color">
                  <input type="text" class="form-control font-monospace" id="brand_primary_color" name="brand_primary_color" value="{{ $currPrimary }}">
                </div>
              </div>
              <div class="col-md-6">
                <label for="brand_accent_color" class="form-label small fw-semibold mb-1">Highlight Accent Color</label>
                <div class="input-group input-group-sm">
                  <input type="color" class="form-control form-control-color" id="brand_accent_picker" value="{{ $currAccent }}" title="Pick accent color">
                  <input type="text" class="form-control font-monospace" id="brand_accent_color" name="brand_accent_color" value="{{ $currAccent }}">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. Announcements, Currency & Tax -->
      <div class="card shadow-sm mb-4">
        <div class="card-header py-3">
          <h5 class="jyc-studio-card-title">
            <span class="jyc-studio-icon-badge"><i class="fas fa-bullhorn"></i></span>
            Top Bar Announcements, Currency &amp; GSTIN
          </h5>
        </div>
        <div class="card-body">
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="brand_announcement_men" class="form-label small fw-semibold">Men Section Top Bar Tagline</label>
              <input type="text" class="form-control" id="brand_announcement_men" name="brand_announcement_men" value="{{ old('brand_announcement_men', \App\Support\Brand::announcement('men')) }}">
            </div>
            <div class="col-md-6">
              <label for="brand_announcement_women" class="form-label small fw-semibold">Women Section Top Bar Tagline</label>
              <input type="text" class="form-control" id="brand_announcement_women" name="brand_announcement_women" value="{{ old('brand_announcement_women', \App\Support\Brand::announcement('women')) }}">
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label for="brand_currency" class="form-label small fw-semibold">Currency Symbol</label>
              <input type="text" class="form-control" id="brand_currency" name="brand_currency" value="{{ old('brand_currency', \App\Support\Brand::currency()) }}" placeholder="₹ or $">
            </div>
            <div class="col-md-4">
              <label for="brand_gstin" class="form-label small fw-semibold">Company GSTIN / Tax ID</label>
              <input type="text" class="form-control font-monospace" id="brand_gstin" name="brand_gstin" value="{{ old('brand_gstin', \App\Support\Brand::gstin()) }}" placeholder="Optional e.g. 07AABCU9603R1ZM">
            </div>
            <div class="col-md-4">
              <label for="gst_rate_default" class="form-label small fw-semibold">Default GST Rate (%) <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="number" step="0.01" name="gst_rate_default" id="gst_rate_default" class="form-control" value="{{ old('gst_rate_default', \App\Models\Setting::getVal('gst_rate_default', '18')) }}" required min="0" max="100">
                <span class="input-group-text">%</span>
              </div>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="shipping_rate_limit" class="form-label small fw-semibold">Free Shipping Threshold <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text">{{ \App\Support\Brand::currency() }}</span>
                <input type="number" step="0.01" name="shipping_rate_limit" id="shipping_rate_limit" class="form-control" value="{{ old('shipping_rate_limit', \App\Models\Setting::getVal('shipping_rate_limit', '1999')) }}" required min="0">
              </div>
              <small class="admin-hint">Set 0 for unconditional free shipping.</small>
            </div>
            <div class="col-md-6">
              <label for="shipping_charge" class="form-label small fw-semibold">Flat Shipping Fee <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text">{{ \App\Support\Brand::currency() }}</span>
                <input type="number" step="0.01" name="shipping_charge" id="shipping_charge" class="form-control" value="{{ old('shipping_charge', \App\Models\Setting::getVal('shipping_charge', '99')) }}" required min="0">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. Contact & Social Channels -->
      <div class="card shadow-sm mb-4">
        <div class="card-header py-3">
          <h5 class="jyc-studio-card-title">
            <span class="jyc-studio-icon-badge"><i class="fas fa-headset"></i></span>
            Contact Details &amp; Social Media Links
          </h5>
        </div>
        <div class="card-body">
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label for="store_phone" class="form-label small fw-semibold">Support Phone</label>
              <input type="text" name="store_phone" id="store_phone" class="form-control" value="{{ old('store_phone', \App\Support\Brand::phone()) }}">
            </div>
            <div class="col-md-4">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="store_whatsapp" class="form-label small fw-semibold m-0">WhatsApp (with Country Code)</label>
                <div class="form-check form-switch m-0">
                  <input class="form-check-input" type="checkbox" role="switch" id="whatsapp_enabled" name="whatsapp_enabled" value="1" {{ old('whatsapp_enabled', \App\Models\Setting::getVal('whatsapp_enabled', '1')) === '1' ? 'checked' : '' }}>
                  <label class="form-check-label small" for="whatsapp_enabled">Float</label>
                </div>
              </div>
              <input type="text" name="store_whatsapp" id="store_whatsapp" class="form-control" value="{{ old('store_whatsapp', \App\Support\Brand::whatsapp()) }}">
            </div>
            <div class="col-md-4">
              <label for="store_email" class="form-label small fw-semibold">Official Support Email</label>
              <input type="email" name="store_email" id="store_email" class="form-control" value="{{ old('store_email', \App\Support\Brand::email()) }}">
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-7">
              <label for="store_address" class="form-label small fw-semibold">Studio / Office Address</label>
              <input type="text" name="store_address" id="store_address" class="form-control" value="{{ old('store_address', \App\Support\Brand::address()) }}">
            </div>
            <div class="col-md-5">
              <label for="business_hours" class="form-label small fw-semibold">Business Hours</label>
              <input type="text" name="business_hours" id="business_hours" class="form-control" value="{{ old('business_hours', \App\Support\Brand::businessHours()) }}">
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="instagram_url" class="form-label small fw-semibold">Instagram URL</label>
              <input type="url" name="instagram_url" id="instagram_url" class="form-control" value="{{ old('instagram_url', \App\Models\Setting::getVal('instagram_url', 'https://instagram.com/jycollection.in')) }}">
            </div>
            <div class="col-md-6">
              <label for="facebook_url" class="form-label small fw-semibold">Facebook URL</label>
              <input type="url" name="facebook_url" id="facebook_url" class="form-control" value="{{ old('facebook_url', \App\Models\Setting::getVal('facebook_url', 'https://facebook.com/jycollection.in')) }}">
            </div>
            <div class="col-md-6">
              <label for="youtube_url" class="form-label small fw-semibold">YouTube URL</label>
              <input type="url" name="youtube_url" id="youtube_url" class="form-control" value="{{ old('youtube_url', \App\Models\Setting::getVal('youtube_url', 'https://youtube.com/@jycollection')) }}">
            </div>
            <div class="col-md-6">
              <label for="pinterest_url" class="form-label small fw-semibold">Pinterest URL</label>
              <input type="url" name="pinterest_url" id="pinterest_url" class="form-control" value="{{ old('pinterest_url', \App\Models\Setting::getVal('pinterest_url', 'https://pinterest.com/jycollection')) }}">
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Payment Gateways (Razorpay & Cashfree) -->
      <div class="card shadow-sm mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h5 class="jyc-studio-card-title">
            <span class="jyc-studio-icon-badge"><i class="fas fa-credit-card"></i></span>
            Payment Gateways (Razorpay &amp; Cashfree)
          </h5>
          <span class="admin-hint small">Leave blank for safe sandbox test mode</span>
        </div>
        <div class="card-body">
          <input type="hidden" name="_payment_settings_present" value="1">
          <div class="row g-4">
            <div class="col-md-6">
              <div class="admin-subpanel p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                  <span class="fw-bold small"><i class="fas fa-bolt admin-accent-icon me-1"></i> Razorpay</span>
                  <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="razorpay_enabled" name="razorpay_enabled" value="1" {{ old('razorpay_enabled', \App\Models\Setting::getVal('razorpay_enabled', '1')) === '1' ? 'checked' : '' }}>
                    <label class="form-check-label small" for="razorpay_enabled">Active</label>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="razorpay_key_id" class="form-label small fw-semibold mb-1">Razorpay Key ID</label>
                  <input type="text" class="form-control form-control-sm font-monospace" id="razorpay_key_id" name="razorpay_key_id" value="{{ old('razorpay_key_id', \App\Models\Setting::getVal('razorpay_key_id')) }}" placeholder="rzp_live_... or rzp_test_...">
                </div>
                <div class="mb-0">
                  <label for="razorpay_key_secret" class="form-label small fw-semibold mb-1">Razorpay Key Secret</label>
                  <input type="password" class="form-control form-control-sm font-monospace" id="razorpay_key_secret" name="razorpay_key_secret" value="{{ old('razorpay_key_secret', \App\Models\Setting::getVal('razorpay_key_secret')) }}" placeholder="••••••••">
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="admin-subpanel p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                  <span class="fw-bold small"><i class="fas fa-shield-halved admin-accent-icon me-1"></i> Cashfree Payments</span>
                  <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="cashfree_enabled" name="cashfree_enabled" value="1" {{ old('cashfree_enabled', \App\Models\Setting::getVal('cashfree_enabled', '1')) === '1' ? 'checked' : '' }}>
                    <label class="form-check-label small" for="cashfree_enabled">Active</label>
                  </div>
                </div>
                <div class="mb-2">
                  <label for="cashfree_env" class="form-label small fw-semibold mb-1">Environment</label>
                  @php $cfEnv = old('cashfree_env', \App\Models\Setting::getVal('cashfree_env', 'sandbox')); @endphp
                  <select class="form-select form-select-sm" id="cashfree_env" name="cashfree_env">
                    <option value="sandbox" {{ $cfEnv === 'sandbox' ? 'selected' : '' }}>Sandbox (Test Mode)</option>
                    <option value="production" {{ $cfEnv === 'production' ? 'selected' : '' }}>Production (Live Mode)</option>
                  </select>
                </div>
                <div class="mb-2">
                  <label for="cashfree_app_id" class="form-label small fw-semibold mb-1">Cashfree App ID</label>
                  <input type="text" class="form-control form-control-sm font-monospace" id="cashfree_app_id" name="cashfree_app_id" value="{{ old('cashfree_app_id', \App\Models\Setting::getVal('cashfree_app_id')) }}" placeholder="CF App ID">
                </div>
                <div class="mb-0">
                  <label for="cashfree_secret_key" class="form-label small fw-semibold mb-1">Cashfree Secret Key</label>
                  <input type="password" class="form-control form-control-sm font-monospace" id="cashfree_secret_key" name="cashfree_secret_key" value="{{ old('cashfree_secret_key', \App\Models\Setting::getVal('cashfree_secret_key')) }}" placeholder="••••••••">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 5. White-Label CMS Pages, Legal & FAQs -->
      <div class="card shadow-sm mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#collapseCmsPages">
          <h5 class="jyc-studio-card-title">
            <span class="jyc-studio-icon-badge"><i class="fas fa-file-contract"></i></span>
            Pages, Privacy Policy, Terms &amp; FAQs (White-Label CMS)
          </h5>
          <span class="btn btn-sm btn-outline-secondary rounded-pill px-3">Edit Page Copy</span>
        </div>
        <div class="collapse show" id="collapseCmsPages">
          <div class="card-body">
            <input type="hidden" name="_cms_present" value="1">
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label for="privacy_policy_content" class="form-label small fw-semibold">Privacy Policy</label>
                <textarea name="privacy_policy_content" id="privacy_policy_content" rows="4" class="form-control form-control-sm">{{ old('privacy_policy_content', \App\Support\Brand::privacyPolicy()) }}</textarea>
              </div>
              <div class="col-md-6">
                <label for="terms_content" class="form-label small fw-semibold">Terms &amp; Conditions</label>
                <textarea name="terms_content" id="terms_content" rows="4" class="form-control form-control-sm">{{ old('terms_content', \App\Support\Brand::termsPolicy()) }}</textarea>
              </div>
              <div class="col-md-4">
                <label for="shipping_policy_content" class="form-label small fw-semibold">Shipping &amp; Dispatch Policy <span class="admin-hint">(1 bullet per line)</span></label>
                <textarea name="shipping_policy_content" id="shipping_policy_content" rows="4" class="form-control form-control-sm">{{ old('shipping_policy_content', \App\Support\Brand::shippingPolicy()) }}</textarea>
              </div>
              <div class="col-md-4">
                <label for="returns_policy_content" class="form-label small fw-semibold">Returns &amp; Size Exchange <span class="admin-hint">(1 bullet per line)</span></label>
                <textarea name="returns_policy_content" id="returns_policy_content" rows="4" class="form-control form-control-sm">{{ old('returns_policy_content', \App\Support\Brand::returnsPolicy()) }}</textarea>
              </div>
              <div class="col-md-4">
                <label for="cod_policy_content" class="form-label small fw-semibold">COD &amp; Cancellation Policy <span class="admin-hint">(1 bullet per line)</span></label>
                <textarea name="cod_policy_content" id="cod_policy_content" rows="4" class="form-control form-control-sm">{{ old('cod_policy_content', \App\Support\Brand::codPolicy()) }}</textarea>
              </div>
              <div class="col-md-6">
                <label for="drop_care_policy_content" class="form-label small fw-semibold">Drop &amp; Wash Care Policy <span class="admin-hint">(1 bullet per line)</span></label>
                <textarea name="drop_care_policy_content" id="drop_care_policy_content" rows="3" class="form-control form-control-sm">{{ old('drop_care_policy_content', \App\Support\Brand::page('drop_care_policy_content', "All graphic prints and washed garments should be washed cold inside-out.\nAvoid direct ironing on puff prints, screen prints, or embroidery.\nAir-dry in shade to preserve GSM weight and structured drape.")) }}</textarea>
              </div>
              <div class="col-md-6">
                <label for="faqs_content" class="form-label small fw-semibold">Dynamic FAQs <span class="admin-hint">(Format: Question | Answer per line)</span></label>
                <textarea name="faqs_content" id="faqs_content" rows="3" class="form-control form-control-sm">{{ old('faqs_content', \App\Models\Setting::getVal('faqs_content', collect(\App\Support\Brand::faqs())->map(fn($f) => $f['q'] . ' | ' . $f['a'])->implode("\n"))) }}</textarea>
              </div>
            </div>

            <h6 class="fw-bold small text-uppercase admin-accent-text mb-3">About Us &amp; Brand Story Copy</h6>
            <div class="row g-3">
              <div class="col-md-4">
                <label for="about_headline" class="form-label small fw-semibold">About Page Headline</label>
                <input type="text" name="about_headline" id="about_headline" class="form-control form-control-sm" value="{{ old('about_headline', \App\Support\Brand::page('about_headline', 'BUILT FOR HEAVYWEIGHT FITS & STREET CULTURE')) }}">
              </div>
              <div class="col-md-4">
                <label for="about_story_p1" class="form-label small fw-semibold">About Intro Paragraph</label>
                <textarea name="about_story_p1" id="about_story_p1" rows="2" class="form-control form-control-sm">{{ old('about_story_p1', \App\Support\Brand::page('about_story_p1', 'Welcome to ' . \App\Support\Brand::name() . ' — ' . \App\Support\Brand::setting('brand_description', config('whitelabel.description')))) }}</textarea>
              </div>
              <div class="col-md-4">
                <label for="about_story_p2" class="form-label small fw-semibold">About Fabric &amp; Craft Paragraph</label>
                <textarea name="about_story_p2" id="about_story_p2" rows="2" class="form-control form-control-sm">{{ old('about_story_p2', \App\Support\Brand::page('about_story_p2', 'We engineer heavyweight drop-shoulder tees, structured silhouettes, and washed utility bottoms with zero shrinkage and sharp street proportions.')) }}</textarea>
              </div>
              <div class="col-md-4">
                <label for="story_headline" class="form-label small fw-semibold">Brand Story Headline</label>
                <input type="text" name="story_headline" id="story_headline" class="form-control form-control-sm" value="{{ old('story_headline', \App\Support\Brand::page('story_headline', \App\Support\Brand::name() . ' — ' . strtoupper(\App\Support\Brand::tagline()))) }}">
              </div>
              <div class="col-md-4">
                <label for="story_quote" class="form-label small fw-semibold">Brand Story Pull Quote</label>
                <input type="text" name="story_quote" id="story_quote" class="form-control form-control-sm" value="{{ old('story_quote', \App\Support\Brand::page('story_quote', 'A statement drop is not just fabric — it is presence on every street.')) }}">
              </div>
              <div class="col-md-4">
                <label for="story_intro" class="form-label small fw-semibold">Brand Story Intro</label>
                <textarea name="story_intro" id="story_intro" rows="2" class="form-control form-control-sm">{{ old('story_intro', \App\Support\Brand::page('story_intro', 'Founded as an independent capsule studio, our collective creates heavyweight silhouettes shaped for contemporary everyday wardrobes.')) }}</textarea>
              </div>
              <div class="col-md-6">
                <label for="story_founders" class="form-label small fw-semibold">Founders / Team Cards <span class="admin-hint">(Format: Name | Role per line)</span></label>
                <textarea name="story_founders" id="story_founders" rows="3" class="form-control form-control-sm">{{ old('story_founders', \App\Models\Setting::getVal('story_founders', collect(\App\Support\Brand::founders())->map(fn($f) => $f['name'] . ' | ' . $f['role'])->implode("\n"))) }}</textarea>
              </div>
              <div class="col-md-6">
                <label for="story_timeline" class="form-label small fw-semibold">Timeline Chapters <span class="admin-hint">(Format: Tag | Title | Description per line)</span></label>
                <textarea name="story_timeline" id="story_timeline" rows="3" class="form-control form-control-sm">{{ old('story_timeline', \App\Models\Setting::getVal('story_timeline', collect(\App\Support\Brand::timeline())->map(fn($t) => $t['year'] . ' | ' . $t['title'] . ' | ' . $t['text'])->implode("\n"))) }}</textarea>
              </div>
              <div class="col-md-6">
                <label for="story_closing_quote" class="form-label small fw-semibold">Closing Banner Quote</label>
                <input type="text" name="story_closing_quote" id="story_closing_quote" class="form-control form-control-sm" value="{{ old('story_closing_quote', \App\Support\Brand::page('story_closing_quote', 'Crafted to stand apart on every street.')) }}">
              </div>
              <div class="col-md-6">
                <label for="story_closing_sub" class="form-label small fw-semibold">Closing Banner Subtitle</label>
                <input type="text" name="story_closing_sub" id="story_closing_sub" class="form-control form-control-sm" value="{{ old('story_closing_sub', \App\Support\Brand::page('story_closing_sub', \App\Support\Brand::name() . ' Studio invites you to wear the movement.')) }}">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Shipping & Google Integrations -->
      <div class="card shadow-sm mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#collapseIntegrations">
          <h5 class="jyc-studio-card-title">
            <span class="jyc-studio-icon-badge"><i class="fas fa-plug"></i></span>
            API Integrations (Shiprocket, Google OAuth &amp; Maps)
          </h5>
          <span class="btn btn-sm btn-outline-secondary rounded-pill px-3">Toggle Keys</span>
        </div>
        <div class="collapse show" id="collapseIntegrations">
          <div class="card-body">
            <h6 class="fw-bold small text-uppercase admin-accent-text mb-3">Shiprocket Logistics</h6>
            <div class="row g-3 mb-4">
              <div class="col-md-4">
                <label for="shiprocket_email" class="form-label small fw-semibold">Shiprocket Email</label>
                <input type="email" name="shiprocket_email" id="shiprocket_email" class="form-control" value="{{ old('shiprocket_email', \App\Models\Setting::getVal('shiprocket_email')) }}" placeholder="shipping@brand.com">
              </div>
              <div class="col-md-4">
                <label for="shiprocket_password" class="form-label small fw-semibold">Shiprocket Password</label>
                <input type="password" name="shiprocket_password" id="shiprocket_password" class="form-control" value="{{ old('shiprocket_password', \App\Models\Setting::getVal('shiprocket_password')) }}" placeholder="••••••••">
              </div>
              <div class="col-md-4">
                <label for="shiprocket_pickup_location" class="form-label small fw-semibold">Pickup Location Nickname</label>
                <input type="text" name="shiprocket_pickup_location" id="shiprocket_pickup_location" class="form-control" value="{{ old('shiprocket_pickup_location', \App\Models\Setting::getVal('shiprocket_pickup_location', 'Primary')) }}">
              </div>
            </div>

            <h6 class="fw-bold small text-uppercase admin-accent-text mb-3">Google OAuth &amp; Maps</h6>
            <div class="row g-3">
              <div class="col-md-6">
                <label for="google_client_id" class="form-label small fw-semibold">Google Client ID</label>
                <input type="text" name="google_client_id" id="google_client_id" class="form-control" value="{{ old('google_client_id', \App\Models\Setting::getVal('google_client_id')) }}">
              </div>
              <div class="col-md-6">
                <label for="google_client_secret" class="form-label small fw-semibold">Google Client Secret</label>
                <input type="password" name="google_client_secret" id="google_client_secret" class="form-control" value="{{ old('google_client_secret', \App\Models\Setting::getVal('google_client_secret')) }}">
              </div>
              <div class="col-md-6">
                <label for="google_redirect_uri" class="form-label small fw-semibold">Google Redirect URI</label>
                <input type="url" name="google_redirect_uri" id="google_redirect_uri" class="form-control" value="{{ old('google_redirect_uri', \App\Models\Setting::getVal('google_redirect_uri', url('/customer/auth/google/callback'))) }}">
              </div>
              <div class="col-md-6">
                <label for="google_maps_api_key" class="form-label small fw-semibold">Google Maps API Key</label>
                <input type="password" name="google_maps_api_key" id="google_maps_api_key" class="form-control" value="{{ old('google_maps_api_key', \App\Models\Setting::getVal('google_maps_api_key')) }}">
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Right Sticky Live Rebrand Preview + Save Bar -->
    <div class="col-lg-4">
      <div class="position-sticky" style="top: 84px;">
        <div class="card shadow-sm mb-3">
          <div class="card-header py-2 px-3">
            <h6 class="mb-0 fw-bold d-flex align-items-center gap-2"><i class="fas fa-eye admin-accent-icon"></i> Live Brand Preview</h6>
          </div>
          <div class="card-body p-3">
            <div class="admin-subpanel p-3 text-center mb-3">
              <img src="{{ $currLogo }}" id="wlLiveLogo" alt="Brand" class="rounded-circle border bg-white p-1 mb-2" style="width: 58px; height: 58px; object-fit: contain;">
              <h5 class="fw-bold mb-0 font-display" id="wlLiveWordmark">{{ \App\Support\Brand::name() }}</h5>
              <small class="admin-hint d-block mb-2" id="wlLiveFullName">{{ \App\Support\Brand::fullName() }}</small>
              <span class="badge rounded-pill px-3 py-1 text-white" id="wlLiveTagline" style="background: {{ $currPrimary }};">{{ \App\Support\Brand::tagline() }}</span>
              <div class="small admin-hint mt-2 font-monospace" id="wlLiveDomain">{{ \App\Support\Brand::domain() }}</div>
            </div>

            <div class="small admin-hint mb-3" style="line-height: 1.55;">
              Changing these fields rebrands the storefront header, footer, SEO meta tags, Drop Pass cards, customer portal, order confirmation emails, and printable GST invoices instantly.
            </div>

            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">
              <i class="fas fa-save me-2"></i> Save Brand &amp; Store Settings
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
  function syncBrandPreview() {
    $('#wlLiveWordmark').text($('#brand_name').val() || 'BRAND');
    $('#wlLiveFullName').text($('#brand_full_name').val() || 'Company Name');
    $('#wlLiveTagline').text($('#brand_tagline').val() || 'Wear Your Style');
    $('#wlLiveDomain').text($('#brand_domain').val() || 'example.com');
    var pColor = $('#brand_primary_color').val() || '#2563eb';
    $('#wlLiveTagline').css('background', pColor);
  }

  $('#brand_name, #brand_full_name, #brand_tagline, #brand_domain, #brand_primary_color').on('input', syncBrandPreview);

  $('#brand_primary_picker').on('input', function() {
    $('#brand_primary_color').val($(this).val()).trigger('input');
  });
  $('#brand_accent_picker').on('input', function() {
    $('#brand_accent_color').val($(this).val());
  });
  $('#brand_primary_color').on('input', function() {
    if (/^#[0-9A-Fa-f]{6}$/.test($(this).val())) $('#brand_primary_picker').val($(this).val());
  });
  $('#brand_accent_color').on('input', function() {
    if (/^#[0-9A-Fa-f]{6}$/.test($(this).val())) $('#brand_accent_picker').val($(this).val());
  });

  $('.wl-palette-btn').on('click', function() {
    var p = $(this).data('primary');
    var a = $(this).data('accent');
    $('#brand_primary_color').val(p);
    $('#brand_primary_picker').val(p);
    $('#brand_accent_color').val(a);
    $('#brand_accent_picker').val(a);
    syncBrandPreview();
  });

  $('#brand_logo').on('change', function(e) {
    var file = e.target.files && e.target.files[0];
    if (file) {
      var reader = new FileReader();
      reader.onload = function(ev) {
        $('#brandLogoPreviewImg, #wlLiveLogo').attr('src', ev.target.result);
      };
      reader.readAsDataURL(file);
    }
  });

  $('#brand_favicon').on('change', function(e) {
    var file = e.target.files && e.target.files[0];
    if (file) {
      var reader = new FileReader();
      reader.onload = function(ev) {
        $('#brandFaviconPreviewImg').attr('src', ev.target.result);
      };
      reader.readAsDataURL(file);
    }
  });
});
</script>
@endpush
