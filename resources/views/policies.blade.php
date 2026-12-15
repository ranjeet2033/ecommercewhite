@extends('layouts.app')

@section('title', 'Policies & Guidelines — ' . $brand['name'] . ' • ' . $brand['full_name'])
@section('meta_description', 'Official store policies for ' . $brand['name'] . ' (' . $brand['domain'] . '): Express Shipping, 7-Day Size Swaps & Returns, Limited Drop Guidelines, COD Policy, and FAQs.')

@push('styles')
<style>
  .policies-container { background-color: #ffffff; color: #0b0f19; }
  .policies-hero { background: #f3f5f8; border-bottom: 1px solid #e2e8f0; }
  .policies-card { background: #ffffff !important; border: 1px solid #e2e8f0 !important; border-radius: 12px !important; color: #0b0f19 !important; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04) !important; }
  .policies-card hr { border-color: #e2e8f0 !important; opacity: 1; }
  .policies-card h3 { color: #0b0f19 !important; font-weight: 700; }
  .policies-card p, .policies-card li, .policies-card ul { color: #475569 !important; }
  .policies-card strong { color: #0b0f19 !important; }
  .policies-nav-link { color: #475569 !important; font-family: var(--font-label); font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; border: 1px solid transparent; }
  .policies-nav-link:hover, .policies-nav-link.active { color: #ffffff !important; background: #0b0f19 !important; border-color: #0b0f19 !important; }
  .policies-nav-link i { color: #2563eb !important; }
  .policies-nav-link:hover i, .policies-nav-link.active i { color: #ffffff !important; }
  .policies-accordion-item { border-color: #e2e8f0 !important; }
  .policies-accordion-btn { color: #0b0f19 !important; font-family: var(--font-label); font-size: 0.82rem; font-weight: 700; letter-spacing: 0.04em; background: #f8fafc !important; }
  .policies-accordion-btn:not(.collapsed) { background-color: #eef2f7 !important; box-shadow: none; color: #2563eb !important; }
</style>
@endpush

@section('content')
<div class="policies-container">
  <div class="policies-hero py-5 text-center">
      <div class="container py-2">
          <span class="badge text-white font-label px-3 py-2 text-uppercase mb-2" style="letter-spacing: 0.14em; background: #0b0f19;">CUSTOMER CARE &amp; LEGAL</span>
          <h1 class="font-display display-5 mb-2" style="color: #0b0f19; font-weight: 800;">Policies &amp; Guidelines</h1>
          <p class="lead text-secondary mx-auto mb-0" style="font-size: 0.95rem; max-width: 700px;">Clear, straightforward policies for shipping, 7-day size swaps, ready-to-wear drops, and COD orders.</p>
      </div>
  </div>

  <div class="container py-5">
      <div class="row g-4">
          <div class="col-lg-3">
              <div class="card policies-card sticky-top" style="top: 100px; z-index: 10;">
                  <div class="card-body p-3">
                      <h6 class="font-label text-dark fw-bold text-uppercase mb-3 px-2" style="letter-spacing: 0.12em;">Navigation</h6>
                      <div class="nav flex-column nav-pills gap-1">
                          <a href="#shipping" class="nav-link policies-nav-link text-start py-2 px-3 rounded"><i class="fa-solid fa-truck-fast me-2"></i>Shipping &amp; Delivery</a>
                          <a href="#returns" class="nav-link policies-nav-link text-start py-2 px-3 rounded"><i class="fa-solid fa-rotate-left me-2"></i>Returns &amp; Size Swaps</a>
                          <a href="#drop-care" class="nav-link policies-nav-link text-start py-2 px-3 rounded"><i class="fa-solid fa-bolt me-2"></i>Drop &amp; Wash Care</a>
                          <a href="#cod-cancellation" class="nav-link policies-nav-link text-start py-2 px-3 rounded"><i class="fa-solid fa-ban me-2"></i>COD Cancellation</a>
                          <a href="#terms" class="nav-link policies-nav-link text-start py-2 px-3 rounded"><i class="fa-solid fa-file-contract me-2"></i>Terms &amp; Conditions</a>
                          <a href="#privacy" class="nav-link policies-nav-link text-start py-2 px-3 rounded"><i class="fa-solid fa-shield-halved me-2"></i>Privacy Policy</a>
                          <a href="#faq" class="nav-link policies-nav-link text-start py-2 px-3 rounded"><i class="fa-solid fa-circle-question me-2"></i>FAQs</a>
                      </div>
                  </div>
              </div>
          </div>

          <div class="col-lg-9">
            <section id="shipping" class="card policies-card mb-4 p-4">
                <h3 class="font-display mb-3"><i class="fa-solid fa-truck-fast me-3 text-primary"></i>Shipping &amp; Delivery Policy</h3>
                <hr class="mb-3">
                <ul class="small d-grid gap-2 mb-0" style="line-height: 1.7;">
                    @foreach(\App\Support\Brand::lines(\App\Support\Brand::shippingPolicy()) as $line)
                      <li>{{ $line }}</li>
                    @endforeach
                </ul>
            </section>

            <section id="returns" class="card policies-card mb-4 p-4">
                <h3 class="font-display mb-3"><i class="fa-solid fa-rotate-left me-3 text-primary"></i>Returns &amp; 7-Day Size Swaps</h3>
                <hr class="mb-3">
                <ul class="small d-grid gap-2 mb-0" style="line-height: 1.7;">
                    @foreach(\App\Support\Brand::lines(\App\Support\Brand::returnsPolicy()) as $line)
                      <li>{{ $line }}</li>
                    @endforeach
                </ul>
            </section>

            <section id="drop-care" class="card policies-card mb-4 p-4">
                <h3 class="font-display mb-3"><i class="fa-solid fa-bolt me-3 text-primary"></i>Limited Drop &amp; Wash Care Guidelines</h3>
                <hr class="mb-3">
                <ul class="small d-grid gap-2 mb-0" style="line-height: 1.7;">
                    @foreach(\App\Support\Brand::lines(\App\Support\Brand::page('drop_care_policy_content', "All " . $brand['name'] . " garments are crafted in limited batch quantities and vaulted once sold out.\nCold machine wash inside-out; hang dry. Never iron directly over high-density puff or DTG prints.")) as $line)
                      <li>{{ $line }}</li>
                    @endforeach
                </ul>
            </section>

            <section id="cod-cancellation" class="card policies-card mb-4 p-4">
                <h3 class="font-display mb-3"><i class="fa-solid fa-ban me-3 text-primary"></i>Cash On Delivery (COD) Policy</h3>
                <hr class="mb-3">
                <ul class="small d-grid gap-2 mb-0" style="line-height: 1.7;">
                    @foreach(\App\Support\Brand::lines(\App\Support\Brand::codPolicy()) as $line)
                      <li>{{ $line }}</li>
                    @endforeach
                </ul>
            </section>

            <section id="terms" class="card policies-card mb-4 p-4">
                <h3 class="font-display mb-3"><i class="fa-solid fa-file-contract me-3 text-primary"></i>Terms &amp; Conditions</h3>
                <hr class="mb-3">
                <p class="small mb-0" style="line-height: 1.7;">{!! nl2br(e(\App\Support\Brand::termsPolicy())) !!}</p>
            </section>

            <section id="privacy" class="card policies-card mb-4 p-4">
                <h3 class="font-display mb-3"><i class="fa-solid fa-shield-halved me-3 text-primary"></i>Privacy Policy</h3>
                <hr class="mb-3">
                <p class="small mb-0" style="line-height: 1.7;">{!! nl2br(e(\App\Support\Brand::privacyPolicy())) !!}</p>
            </section>

            <section id="faq" class="card policies-card mb-4 p-4">
                <h3 class="font-display mb-3"><i class="fa-solid fa-circle-question me-3 text-primary"></i>Frequently Asked Questions</h3>
                <hr class="mb-3">
                <div class="accordion accordion-flush" id="policyFaqAccordion">
                    @foreach(\App\Support\Brand::faqs() as $idx => $faq)
                      <div class="accordion-item policies-accordion-item">
                          <h2 class="accordion-header">
                              <button class="accordion-button collapsed policies-accordion-btn py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faqItem{{ $idx }}">
                                  {{ $faq['q'] }}
                              </button>
                          </h2>
                          <div id="faqItem{{ $idx }}" class="accordion-collapse collapse" data-bs-parent="#policyFaqAccordion">
                              <div class="accordion-body small text-secondary" style="line-height: 1.6;">
                                  {{ $faq['a'] }}
                              </div>
                          </div>
                      </div>
                    @endforeach
                </div>
            </section>
          </div>
      </div>
  </div>
</div>
@endsection
