@php
  $isEdit = isset($product) && $product;
  $currGender = old('gender', $isEdit ? ($product->gender ?? 'men') : ($defaultGender ?? 'men'));

  $descData = [];
  if ($isEdit && $product->description) {
      if (str_starts_with($product->description, '{')) {
          $descData = json_decode($product->description, true) ?: [];
      } else {
          $descData['general_desc'] = $product->description;
      }
  }

  $existingSizes = $isEdit ? $product->variants->pluck('size')->filter()->toArray() : [];
  $selectedSizesOld = old('selected_sizes');
  $knownSizesList = ($knownSizes ?? collect(['Free Size', 'XS', 'S', 'M', 'L', 'XL', 'XXL']))->values()->all();
  $customSizesDefault = $isEdit
      ? implode(', ', array_filter($existingSizes, fn($s) => !in_array($s, $knownSizesList)))
      : '';

  $currGst = (float) old('gst_rate', $isEdit ? ($product->gst_rate ?? 0) : ($defaultGst ?? 5));
  $selectedCols = old('collections', $isEdit ? ($selectedCollections ?? []) : []);
  $selectedTagIds = old('tags', $isEdit ? ($selectedTags ?? []) : []);

  $previewCover = asset($currGender === 'women' ? 'images/women_cat_tops.jpg' : 'images/cat_tees.jpg');
  if ($isEdit && $product->images->isNotEmpty()) {
      $primaryImg = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
      if ($primaryImg && $primaryImg->file_path) {
          $previewCover = asset(ltrim($primaryImg->file_path, '/'));
      }
  }
@endphp

<!-- Studio Top Action Bar -->
<div class="jyc-studio-topbar mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
      <a href="{{ route('admin.products.index') }}" class="text-decoration-none admin-hint small fw-semibold">
        <i class="fas fa-arrow-left me-1"></i> Products
      </a>
      <span class="admin-hint small">/</span>
      <span id="headerSectionBadge" class="badge rounded-pill px-2 py-1 {{ $currGender === 'women' ? 'bg-danger' : 'bg-primary' }}">
        {{ strtoupper($currGender) }} SECTION
      </span>
      @if($isEdit)
        <span class="badge bg-secondary text-white font-monospace">{{ $product->sku ?: ('ID #' . $product->id) }}</span>
        <span class="badge {{ ($product->is_active && $product->is_approved) ? 'bg-success' : 'bg-secondary' }} rounded-pill">
          {{ ($product->is_active && $product->is_approved) ? 'Live on Storefront' : 'Hidden / Draft' }}
        </span>
      @else
        <span class="badge bg-primary bg-opacity-15 admin-accent-text rounded-pill">New Drop</span>
      @endif
    </div>
    <h4 class="fw-bold mb-0 font-display" id="liveHeaderTitle">
      {{ $isEdit ? $product->name : 'Add Streetwear Drop' }}
    </h4>
  </div>
  <div class="d-flex flex-wrap align-items-center gap-2">
    @if($isEdit && $product->slug)
      <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="btn btn-outline-sky btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-1">
        <i class="fas fa-external-link-alt"></i> Preview Storefront
      </a>
    @endif
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">Discard</a>
    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
      <i class="fas fa-save me-1"></i> {{ $isEdit ? 'Save Changes' : 'Publish Drop' }}
    </button>
  </div>
</div>

<!-- Quick Section Jump Bar -->
<div class="jyc-jump-bar mb-4">
  <a href="#sec-overview" class="jyc-jump-pill active"><i class="fas fa-shirt"></i> Overview</a>
  <a href="#sec-media" class="jyc-jump-pill"><i class="fas fa-images"></i> Studio Media</a>
  <a href="#sec-pricing" class="jyc-jump-pill"><i class="fas fa-indian-rupee-sign"></i> Pricing &amp; Tax</a>
  <a href="#sec-variants" class="jyc-jump-pill"><i class="fas fa-boxes-stacked"></i> Sizes &amp; Variants</a>
  <a href="#sec-specs" class="jyc-jump-pill"><i class="fas fa-sliders"></i> Tech Specs</a>
  <a href="#sec-seo" class="jyc-jump-pill"><i class="fas fa-magnifying-glass"></i> SEO Preview</a>
  @if($isEdit)
    <a href="#sec-qa" class="jyc-jump-pill">
      <i class="fas fa-comments"></i> Q&amp;A
      @if($product->questions->count() > 0)
        <span class="badge bg-primary text-white ms-1">{{ $product->questions->count() }}</span>
      @endif
    </a>
  @endif
</div>

@if($errors->any())
  <div class="admin-alert-danger mb-4 p-3">
    <div class="d-flex align-items-center mb-1">
      <i class="fas fa-exclamation-circle me-2 fs-5"></i>
      <strong>Please review and fix the following validation errors:</strong>
    </div>
    <ul class="mb-0 ps-4 small">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="row g-4">
  <!-- LEFT WORKSPACE: Clean Modular Shopify-Style Cards -->
  <div class="col-lg-8">

    <!-- 1. OVERVIEW: Title, Descriptions & Materials -->
    <div class="card shadow-sm mb-4" id="sec-overview">
      <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="jyc-studio-card-title">
          <span class="jyc-studio-icon-badge"><i class="fas fa-shirt"></i></span>
          Title, Editorial Story &amp; Fabric
        </h5>
        <span class="admin-hint small">Required core info</span>
      </div>
      <div class="card-body">
        <div class="mb-4">
          <label for="name" class="form-label fw-semibold">Product Title <span class="text-danger">*</span></label>
          <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $isEdit ? $product->name : '') }}" placeholder="e.g. Acid Wash 240 GSM Boxy Tee" required>
          @error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-4">
          <div class="col-md-5">
            <label for="summary" class="form-label fw-semibold">Short Card Tagline</label>
            <textarea class="form-control" id="summary" name="summary" rows="3" placeholder="e.g. 240 GSM drop-shoulder tee with enzyme bio-wash.">{{ old('summary', $isEdit ? $product->summary : '') }}</textarea>
            <small class="admin-hint d-block mt-1">Appears cleanly on quick-view cards.</small>
          </div>
          <div class="col-md-7">
            <label for="general_desc" class="form-label fw-semibold">Full Fit &amp; Fabric Story</label>
            <textarea class="form-control" id="general_desc" name="general_desc" rows="3" placeholder="Describe GSM weight, silhouette drape, print feel, and wash instructions...">{{ old('general_desc', $descData['general_desc'] ?? '') }}</textarea>
            <small class="admin-hint d-block mt-1">Displayed on the Product Details storytelling block.</small>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label for="material" class="form-label fw-semibold">Fabric / GSM Material</label>
            <input type="text" list="jycMaterialsList" class="form-control @error('material') is-invalid @enderror" id="material" name="material" value="{{ old('material', $isEdit ? ($product->material ?: ($descData['fabric'] ?? '')) : '') }}" placeholder="e.g. 240 GSM Combed Cotton">
            <datalist id="jycMaterialsList">
              @foreach(($knownMaterials ?? collect()) as $mat)
                <option value="{{ $mat }}">
              @endforeach
            </datalist>
            <div class="d-flex flex-wrap gap-1 mt-2">
              @foreach(($knownMaterials ?? collect())->take(5) as $mat)
                <button type="button" class="btn quick-fill-chip" data-target="#material" data-value="{{ $mat }}">{{ $mat }}</button>
              @endforeach
            </div>
          </div>

          <div class="col-md-6">
            <label for="occasion" class="form-label fw-semibold">Vibe / Scene</label>
            <input type="text" list="jycOccasionsList" class="form-control @error('occasion') is-invalid @enderror" id="occasion" name="occasion" value="{{ old('occasion', $isEdit ? $product->occasion : '') }}" placeholder="e.g. Street, Campus, Night-Out">
            <datalist id="jycOccasionsList">
              @foreach(($knownOccasions ?? collect()) as $occ)
                <option value="{{ $occ }}">
              @endforeach
            </datalist>
            <div class="d-flex flex-wrap gap-1 mt-2">
              @foreach(($knownOccasions ?? collect())->take(5) as $occ)
                <button type="button" class="btn quick-fill-chip" data-target="#occasion" data-value="{{ $occ }}">{{ $occ }}</button>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. STUDIO MEDIA: Drag & Drop Upload + Gallery -->
    <div class="card shadow-sm mb-4" id="sec-media">
      <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="jyc-studio-card-title">
          <span class="jyc-studio-icon-badge"><i class="fas fa-images"></i></span>
          Studio Media Gallery
        </h5>
        <span class="admin-hint small">3:4 Portrait · 1200×1600px</span>
      </div>
      <div class="card-body">
        <div class="jyc-dropzone mb-3" id="mediaDropzone">
          <input class="@error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                 type="file"
                 id="images"
                 name="images[]"
                 multiple
                 accept="image/*"
                 style="position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;"
                 {{ $isEdit ? '' : 'required' }}>
          <div class="jyc-dropzone-icon"><i class="fas fa-cloud-arrow-up"></i></div>
          <h6 class="fw-bold mb-1">
            {{ $isEdit ? 'Drop additional product angles here, or click to browse' : 'Drop product studio photos here, or click to browse *' }}
          </h6>
          <p class="admin-hint small mb-0">
            Supports JPEG, PNG, WEBP up to 5MB each. First or starred angle renders on cards &amp; 3D lookbook.
          </p>
        </div>
        @error('images') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror
        @error('images.*') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror

        <div class="row g-3 mb-3 {{ $isEdit ? 'd-none' : '' }}" id="image-previews-wrap">
          <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
              <span class="small fw-bold admin-accent-text"><i class="fas fa-sparkles me-1"></i> New Uploads Queue</span>
            </div>
          </div>
          <div class="col-12">
            <div class="row g-3" id="image-previews"></div>
          </div>
        </div>

        @if($isEdit)
          <div class="mt-2">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
              <span class="small fw-bold"><i class="fas fa-photo-film admin-accent-icon me-1"></i> Existing Studio Angles ({{ $product->images->count() }})</span>
              <span class="admin-hint small">Select Primary cover photo</span>
            </div>
            <div class="row g-3" id="existing-media-grid">
              @forelse($product->images as $image)
                <div class="col-6 col-sm-4 col-md-3" id="img-card-{{ $image->id }}">
                  <div class="card admin-media-card h-100 shadow-sm overflow-hidden text-center mb-0">
                    <img src="{{ asset(ltrim($image->file_path, '/')) }}" class="card-img-top" style="height: 155px; object-fit: cover; object-position: top center; background: #0f172a;" alt="Product Image" onerror="this.src='/images/cat_tees.jpg'">
                    <div class="card-body p-2 d-flex flex-column align-items-center gap-2">
                      <div class="form-check m-0">
                        <input class="form-check-input me-1 existing-primary-radio" type="radio" name="primary_image_choice" value="existing_{{ $image->id }}" id="primary_existing_{{ $image->id }}" data-src="{{ asset(ltrim($image->file_path, '/')) }}" {{ $image->is_primary ? 'checked' : '' }}>
                        <label class="form-check-label admin-accent-text small fw-bold" for="primary_existing_{{ $image->id }}">Primary</label>
                      </div>
                      <div class="w-100 d-flex justify-content-between align-items-center border-top border-secondary border-opacity-25 pt-2">
                        <span class="badge bg-secondary text-white font-monospace">View {{ $image->sort_order + 1 }}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger border-0 p-1 delete-gallery-img" data-id="{{ $image->id }}" title="Delete image">
                          <i class="fas fa-trash"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              @empty
                <div class="col-12 text-center py-4 admin-hint small">No images uploaded for this product yet.</div>
              @endforelse
            </div>
          </div>
        @endif
      </div>
    </div>

    <!-- 3. PRICING & TAX -->
    <div class="card shadow-sm mb-4" id="sec-pricing">
      <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="jyc-studio-card-title">
          <span class="jyc-studio-icon-badge"><i class="fas fa-indian-rupee-sign"></i></span>
          Pricing &amp; GST
        </h5>
        <span id="liveDiscountBadge" class="badge rounded-pill px-3 py-1 bg-secondary text-white">MRP Selling Price</span>
      </div>
      <div class="card-body">
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label for="price" class="form-label small fw-semibold mb-1">MRP / Base Price (₹) <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text">₹</span>
              <input type="number" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $isEdit ? $product->price : '') }}" placeholder="1299.00" required>
            </div>
            @error('price') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-4">
            <label for="sale_price" class="form-label small fw-semibold mb-1">Offer / Sale Price (₹)</label>
            <div class="input-group">
              <span class="input-group-text">₹</span>
              <input type="number" step="0.01" min="0" class="form-control @error('sale_price') is-invalid @enderror" id="sale_price" name="sale_price" value="{{ old('sale_price', $isEdit ? $product->sale_price : '') }}" placeholder="Optional ≤ MRP">
            </div>
            @error('sale_price') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-4">
            <label for="gst_rate" class="form-label small fw-semibold mb-1">GST Tax Slab</label>
            <select class="form-select @error('gst_rate') is-invalid @enderror" id="gst_rate" name="gst_rate">
              <option value="0" {{ $currGst == 0 ? 'selected' : '' }}>0% GST</option>
              <option value="5" {{ $currGst == 5 ? 'selected' : '' }}>5% GST (Apparel &le; ₹1000)</option>
              <option value="12" {{ $currGst == 12 ? 'selected' : '' }}>12% GST (Apparel &gt; ₹1000)</option>
              <option value="18" {{ $currGst == 18 ? 'selected' : '' }}>18% GST</option>
            </select>
          </div>
        </div>

        <div class="admin-subpanel p-3">
          <div class="row text-center g-2">
            <div class="col-4 border-end border-secondary border-opacity-25">
              <small class="admin-hint d-block" style="font-size: 0.72rem;">Storefront Price</small>
              <span class="fw-bold fs-6" id="pricingSummaryFinal">₹0</span>
            </div>
            <div class="col-4 border-end border-secondary border-opacity-25">
              <small class="admin-hint d-block" style="font-size: 0.72rem;">Buyer Savings</small>
              <span class="fw-bold fs-6 text-success" id="pricingSummarySave">₹0</span>
            </div>
            <div class="col-4">
              <small class="admin-hint d-block" style="font-size: 0.72rem;">Tax Rate</small>
              <span class="fw-bold fs-6 admin-accent-text" id="pricingSummaryGst">{{ $currGst }}% GST</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 4. INVENTORY, FIT SIZES & VARIANTS -->
    <div class="card shadow-sm mb-4" id="sec-variants">
      <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="jyc-studio-card-title">
          <span class="jyc-studio-icon-badge"><i class="fas fa-boxes-stacked"></i></span>
          Sizes, SKU &amp; Color Variants
        </h5>
        <span class="admin-hint small">Syncs to Size Filter &amp; Stock</span>
      </div>
      <div class="card-body">
        <!-- Fit Sizes -->
        <div class="admin-subpanel mb-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <label class="admin-subpanel-title mb-0"><i class="fas fa-ruler-horizontal admin-accent-icon"></i> Available Fit Sizes</label>
            <span class="admin-hint small">Select sizes for instant variant generation</span>
          </div>
          <div class="d-flex flex-wrap gap-2 mb-3">
            @foreach($knownSizesList as $sz)
              @php
                $isChecked = is_array($selectedSizesOld)
                    ? in_array($sz, $selectedSizesOld)
                    : ($isEdit ? in_array($sz, $existingSizes) : in_array($sz, ['S', 'M', 'L', 'XL']));
                $szId = 'sz_' . \Illuminate\Support\Str::slug($sz);
              @endphp
              <div class="form-check form-check-inline m-0">
                <input class="btn-check size-chip-input" type="checkbox" name="selected_sizes[]" value="{{ $sz }}" id="{{ $szId }}" {{ $isChecked ? 'checked' : '' }}>
                <label class="btn btn-sm px-3 size-chip-label" for="{{ $szId }}">{{ $sz }}</label>
              </div>
            @endforeach
          </div>
          <input type="text" class="form-control form-control-sm" name="custom_sizes_text" value="{{ old('custom_sizes_text', $customSizesDefault) }}" placeholder="Extra waist/numeric sizes (comma separated e.g. 28, 30, 32, 34)">
        </div>

        <!-- Master SKU & Barcode -->
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <label for="sku" class="form-label small fw-semibold mb-1">Master SKU</label>
            <input type="text" class="form-control @error('sku') is-invalid @enderror" id="sku" name="sku" value="{{ old('sku', $isEdit ? $product->sku : '') }}" placeholder="Auto-generated if blank">
            @error('sku') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-4">
            <label for="barcode" class="form-label small fw-semibold mb-1">Barcode (EAN / UPC)</label>
            <input type="text" class="form-control" id="barcode" name="barcode" value="{{ old('barcode', $isEdit ? $product->barcode : '') }}" placeholder="Optional barcode">
          </div>
          @if(!$isEdit)
            <div class="col-md-4">
              <label for="stock" class="form-label small fw-semibold mb-1">Default Stock / Size</label>
              <input type="number" min="0" class="form-control" id="stock" name="stock" value="{{ old('stock', '15') }}">
            </div>
          @endif
        </div>

        <!-- Matrix Generator -->
        <div class="admin-subpanel mb-3">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
              <h6 class="admin-subpanel-title mb-1"><i class="fas fa-wand-magic-sparkles admin-accent-icon"></i> Variant Matrix Generator</h6>
              <small class="admin-hint">Add per-colorway &amp; size rows with individual stock or price overrides.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <input type="text" id="bulkVariantColor" list="jycColorsList" class="form-control form-control-sm" style="width:130px;" value="Black" placeholder="Color">
              <input type="number" id="bulkVariantStock" class="form-control form-control-sm" style="width:82px;" value="15" min="0" placeholder="Stock">
              <button type="button" id="generateVariantsBtn" class="btn btn-sm btn-outline-sky rounded-pill px-3">
                <i class="fas fa-bolt me-1"></i> Generate Matrix
              </button>
              <button type="button" id="add-variant-btn" class="btn btn-sm btn-primary rounded-pill px-3">
                <i class="fas fa-plus me-1"></i> Add Row
              </button>
            </div>
          </div>
        </div>

        <datalist id="jycColorsList">
          @foreach(($knownColors ?? collect()) as $col)
            <option value="{{ $col }}">
          @endforeach
        </datalist>

        <div class="table-responsive rounded-3 border border-secondary border-opacity-25">
          <table class="table align-middle table-hover mb-0" id="variants-table">
            <thead>
              <tr>
                <th>Color <span class="text-danger">*</span></th>
                <th>Size <span class="text-danger">*</span></th>
                <th>Fabric Note</th>
                <th>Variant SKU</th>
                <th>Stock <span class="text-danger">*</span></th>
                <th>Price (₹)</th>
                <th style="width: 44px;"></th>
              </tr>
            </thead>
            <tbody>
              @if($isEdit)
                @foreach($product->variants as $index => $variant)
                  <tr id="variant-row-{{ $index }}">
                    <td>
                      <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                      <input type="text" name="variants[{{ $index }}][color]" list="jycColorsList" class="form-control form-control-sm" value="{{ $variant->color ?: 'Black' }}" required>
                    </td>
                    <td><input type="text" name="variants[{{ $index }}][size]" class="form-control form-control-sm" value="{{ $variant->size }}" required></td>
                    <td><input type="text" name="variants[{{ $index }}][fabric]" class="form-control form-control-sm" value="{{ $variant->fabric }}"></td>
                    <td><input type="text" name="variants[{{ $index }}][sku]" class="form-control form-control-sm font-monospace" value="{{ $variant->sku }}"></td>
                    <td><input type="number" name="variants[{{ $index }}][stock]" class="form-control form-control-sm" value="{{ $variant->stock }}" required min="0"></td>
                    <td><input type="number" name="variants[{{ $index }}][price]" class="form-control form-control-sm" value="{{ $variant->price }}" min="0" step="0.01"></td>
                    <td>
                      <button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle remove-variant" data-index="{{ $index }}" title="Remove row"><i class="fas fa-trash"></i></button>
                    </td>
                  </tr>
                @endforeach
              @endif
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- 5. TECHNICAL GARMENT SPECS & SLA (Collapsible to keep UI clean) -->
    <div class="card shadow-sm mb-4" id="sec-specs">
      <div class="card-header py-3 d-flex justify-content-between align-items-center" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#collapseTechSpecs" aria-expanded="{{ $isEdit ? 'true' : 'false' }}">
        <h5 class="jyc-studio-card-title">
          <span class="jyc-studio-icon-badge"><i class="fas fa-sliders"></i></span>
          Garment Technical Specs, Dispatch SLA &amp; Display Rating
        </h5>
        <span class="btn btn-sm btn-outline-secondary rounded-pill px-3">
          <i class="fas fa-chevron-down me-1"></i> Toggle Specs
        </span>
      </div>
      <div class="collapse {{ $isEdit ? 'show' : '' }}" id="collapseTechSpecs">
        <div class="card-body">
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label for="work" class="form-label small fw-semibold mb-1">Print &amp; Wash Finish</label>
              <input type="text" class="form-control form-control-sm" id="work" name="work" value="{{ old('work', $descData['work'] ?? '') }}" placeholder="e.g. Acid Bio-Wash / Puff Print">
            </div>
            <div class="col-md-4">
              <label for="size" class="form-label small fw-semibold mb-1">Fit &amp; Silhouette Spec</label>
              <input type="text" class="form-control form-control-sm" id="size" name="size" value="{{ old('size', $descData['size'] ?? '') }}" placeholder="e.g. Boxy Drop-Shoulder / Baby Fit">
            </div>
            <div class="col-md-4">
              <label for="weight" class="form-label small fw-semibold mb-1">Parcel Weight</label>
              <input type="text" class="form-control form-control-sm" id="weight" name="weight" value="{{ old('weight', $descData['weight'] ?? '') }}" placeholder="e.g. 420g / 0.45 kg">
            </div>
            <div class="col-md-4">
              <label for="blouse" class="form-label small fw-semibold mb-1">Chest / Sleeve Fit</label>
              <input type="text" class="form-control form-control-sm" id="blouse" name="blouse" value="{{ old('blouse', $descData['blouse'] ?? '') }}" placeholder="e.g. Dropped shoulder, relaxed sleeve">
            </div>
            <div class="col-md-4">
              <label for="lehenga" class="form-label small fw-semibold mb-1">Bottom / Cargo Cut</label>
              <input type="text" class="form-control form-control-sm" id="lehenga" name="lehenga" value="{{ old('lehenga', $descData['lehenga'] ?? '') }}" placeholder="e.g. 6-pocket wide-leg toggle hem">
            </div>
            <div class="col-md-4">
              <label for="dupatta" class="form-label small fw-semibold mb-1">Collar / Hood Spec</label>
              <input type="text" class="form-control form-control-sm" id="dupatta" name="dupatta" value="{{ old('dupatta', $descData['dupatta'] ?? '') }}" placeholder="e.g. 2cm ribbed crew / Cuban collar">
            </div>
            <div class="col-md-4">
              <label for="whats_included" class="form-label small fw-semibold mb-1">In The Box</label>
              <input type="text" class="form-control form-control-sm" id="whats_included" name="whats_included" value="{{ old('whats_included', $descData['whats_included'] ?? ('1 Streetwear Piece + ' . $brand['name'] . ' Zip Pouch')) }}">
            </div>
            <div class="col-md-4">
              <label for="dispatch_time" class="form-label small fw-semibold mb-1">Dispatch SLA</label>
              <input type="text" class="form-control form-control-sm" id="dispatch_time" name="dispatch_time" value="{{ old('dispatch_time', $descData['dispatch_time'] ?? ($defaultDispatch ?? '24 Hours Studio Dispatch')) }}">
            </div>
            <div class="col-md-4">
              <label for="delivery_time" class="form-label small fw-semibold mb-1">Delivery Timeline</label>
              <input type="text" class="form-control form-control-sm" id="delivery_time" name="delivery_time" value="{{ old('delivery_time', $descData['delivery_time'] ?? ($defaultDelivery ?? '3-5 Business Days')) }}">
            </div>
          </div>

          <div class="row g-3 mt-2 pt-3 border-top border-secondary border-opacity-25">
            <div class="col-md-6">
              <label for="rating" class="form-label small fw-semibold mb-1">Display Star Rating (1.0 – 5.0)</label>
              <input type="number" step="0.1" min="1.0" max="5.0" class="form-control form-control-sm" id="rating" name="rating" value="{{ old('rating', $isEdit ? $product->rating : '4.8') }}">
            </div>
            <div class="col-md-6">
              <label for="reviews_count" class="form-label small fw-semibold mb-1">Display Reviews Count</label>
              <input type="number" min="0" class="form-control form-control-sm" id="reviews_count" name="reviews_count" value="{{ old('reviews_count', $isEdit ? $product->reviews_count : '0') }}">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 6. SEARCH ENGINE LISTING (SEO) + LIVE SERP PREVIEW -->
    <div class="card shadow-sm mb-4" id="sec-seo">
      <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="jyc-studio-card-title">
          <span class="jyc-studio-icon-badge"><i class="fas fa-magnifying-glass"></i></span>
          Search Engine Listing (SEO)
        </h5>
        <span class="admin-hint small">Google Search Preview</span>
      </div>
      <div class="card-body">
        <div class="jyc-serp-preview mb-4">
          <div class="jyc-serp-url" id="serpUrlPreview">https://{{ $brand['domain'] }} › product › {{ $isEdit && $product->slug ? $product->slug : 'streetwear-drop' }}</div>
          <div class="jyc-serp-title" id="serpTitlePreview">{{ old('meta_title', $isEdit ? ($product->meta_title ?: $product->name) : ('Streetwear Drop — ' . $brand['name'])) }}</div>
          <p class="jyc-serp-desc" id="serpDescPreview">{{ old('meta_description', $isEdit ? ($product->meta_description ?: ($product->summary ?: ($brand['description']))) : $brand['description']) }}</p>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="meta_title" class="form-label fw-semibold mb-0">SEO Meta Title</label>
            <small class="admin-hint font-monospace" id="metaTitleCount">0 / 60 recommended</small>
          </div>
          <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $isEdit ? $product->meta_title : '') }}" placeholder="e.g. Acid Wash 240 GSM Boxy Tee — {{ $brand['name'] }}">
        </div>
        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="meta_description" class="form-label fw-semibold mb-0">SEO Meta Description</label>
            <small class="admin-hint font-monospace" id="metaDescCount">0 / 160 recommended</small>
          </div>
          <textarea class="form-control" id="meta_description" name="meta_description" rows="2" placeholder="Shop heavyweight Gen-Z oversized streetwear engineered by {{ $brand['name'] }} ({{ $brand['domain'] }})...">{{ old('meta_description', $isEdit ? $product->meta_description : '') }}</textarea>
        </div>
        <div class="mb-0">
          <label for="meta_keywords" class="form-label fw-semibold">SEO Keywords</label>
          <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $isEdit ? $product->meta_keywords : '') }}" placeholder="e.g. oversized tee, genz streetwear, boxy hoodie, parachute cargo, jyc">
        </div>
      </div>
    </div>

    @if($isEdit)
      <!-- 7. CUSTOMER Q&A MODERATION -->
      <div class="card shadow-sm mb-4" id="sec-qa">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h5 class="jyc-studio-card-title">
            <span class="jyc-studio-icon-badge"><i class="fas fa-comments"></i></span>
            Customer Q&amp;A ({{ $product->questions->count() }})
          </h5>
        </div>
        <div class="card-body">
          <div class="d-flex flex-column gap-3">
            @forelse($product->questions as $q)
              <div class="admin-subpanel">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                  <div>
                    <span class="badge {{ $q->is_approved ? 'bg-success' : 'bg-primary' }} mb-1">{{ $q->is_approved ? 'Approved FAQ' : 'Pending Moderation' }}</span>
                    <p class="mb-1 fw-semibold">{{ $q->question_text }}</p>
                    <small class="admin-hint">Asked by {{ $q->customer->first_name ?? 'Guest' }} · {{ $q->created_at->diffForHumans() }}</small>
                  </div>
                  <div class="d-flex gap-1">
                    @if(!$q->is_approved)
                      <button type="button" class="btn btn-sm btn-outline-success qa-action-btn" data-action="{{ route('admin.questions.approve', $q->id) }}" data-method="POST"><i class="fas fa-check"></i> Approve</button>
                    @endif
                    <button type="button" class="btn btn-sm btn-outline-danger qa-action-btn" data-action="{{ route('admin.questions.destroy', $q->id) }}" data-method="DELETE"><i class="fas fa-trash"></i></button>
                  </div>
                </div>
                <div class="input-group input-group-sm mt-2">
                  <input type="text" id="answer-{{ $q->id }}" class="form-control" value="{{ $q->answer_text }}" placeholder="Write official reply...">
                  <button type="button" class="btn btn-primary qa-reply-btn" data-action="{{ route('admin.questions.answer', $q->id) }}" data-input-id="answer-{{ $q->id }}">Reply</button>
                </div>
              </div>
            @empty
              <div class="admin-subpanel text-center py-4 admin-hint small">No customer questions asked for this drop yet.</div>
            @endforelse
          </div>
        </div>
      </div>
    @endif
  </div>

  <!-- RIGHT SIDEBAR: Live Storefront Card Preview + Organization + Placement -->
  <div class="col-lg-4">
    <div class="position-sticky" style="top: 84px;">

      <!-- Live Storefront Card Mini-Preview -->
      <div class="card shadow-sm mb-3">
        <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center">
          <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
            <i class="fas fa-eye admin-accent-icon"></i> Live Storefront Card
          </h6>
          <span class="badge rounded-pill {{ $currGender === 'women' ? 'bg-danger' : 'bg-primary' }}" id="previewCardGender">{{ strtoupper($currGender) }}</span>
        </div>
        <div class="card-body p-3">
          <div class="position-relative mb-3">
            <img src="{{ $previewCover }}" id="previewCardImg" alt="Storefront Card Preview" class="jyc-live-preview-img border border-secondary border-opacity-25">
            <span class="badge bg-success position-absolute top-0 start-0 m-2 d-none" id="previewCardBadge"></span>
          </div>
          <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
            <span class="admin-hint text-uppercase fw-semibold" style="font-size: 0.7rem;" id="previewCardMeta">{{ $brand['name'] }} Studio</span>
          </div>
          <h6 class="fw-bold mb-1 text-truncate" id="previewCardTitle">{{ $isEdit ? $product->name : 'New Streetwear Drop' }}</h6>
          <div class="d-flex align-items-baseline gap-2" id="previewCardPriceRow">
            <span class="fw-bold admin-accent-text" id="previewCardPrice">₹{{ $isEdit ? number_format($product->sale_price ?: $product->price, 0) : '0' }}</span>
            <small class="admin-hint text-decoration-line-through d-none" id="previewCardMrp"></small>
          </div>
        </div>
      </div>

      <!-- Section, Organization & Visibility -->
      <div class="card shadow-sm mb-3">
        <div class="card-header py-2 px-3">
          <h6 class="mb-0 fw-bold d-flex align-items-center gap-2"><i class="fas fa-sitemap admin-accent-icon"></i> Store Section &amp; Organization</h6>
        </div>
        <div class="card-body p-3">
          <label class="form-label small fw-semibold mb-2">Store Section <span class="text-danger">*</span></label>
          <div class="jyc-gender-switch mb-2">
            <button type="button" class="jyc-gender-btn {{ $currGender === 'men' ? 'active-men' : '' }}" data-gender-choice="men">
              <i class="fas fa-mars me-1"></i> Men
            </button>
            <button type="button" class="jyc-gender-btn {{ $currGender === 'women' ? 'active-women' : '' }}" data-gender-choice="women">
              <i class="fas fa-venus me-1"></i> Women
            </button>
          </div>
          <select name="gender" id="gender" class="form-select d-none @error('gender') is-invalid @enderror" required>
            <option value="men" {{ $currGender === 'men' ? 'selected' : '' }}>Men</option>
            <option value="women" {{ $currGender === 'women' ? 'selected' : '' }}>Women</option>
          </select>

          <div class="mb-3 mt-3">
            <label for="category_id" class="form-label small fw-semibold mb-1">Category <span class="text-danger">*</span></label>
            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
              <option value="">Select Category</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" data-gender="{{ $category->gender ?? 'men' }}" data-slug="{{ strtolower($category->slug) }}" {{ old('category_id', $isEdit ? $product->category_id : '') == $category->id ? 'selected' : '' }}>
                  {{ $category->name }} ({{ ucfirst($category->gender ?? 'men') }})
                </option>
              @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
          </div>

          <div class="mb-0">
            <label for="brand_id" class="form-label small fw-semibold mb-1">Label / Brand</label>
            <select name="brand_id" id="brand_id" class="form-select @error('brand_id') is-invalid @enderror">
              <option value="">Select Brand</option>
              @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ old('brand_id', $isEdit ? $product->brand_id : '') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>

      <!-- Publish & Storefront Placement Rails -->
      <div class="card shadow-sm mb-3">
        <div class="card-header py-2 px-3">
          <h6 class="mb-0 fw-bold d-flex align-items-center gap-2"><i class="fas fa-rocket admin-accent-icon"></i> Publish &amp; Placement</h6>
        </div>
        <div class="card-body p-2">
          <div class="admin-switch-row">
            <label class="form-check-label fw-semibold small mb-0" for="is_active">Active in Catalog</label>
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $isEdit ? $product->is_active : true) ? 'checked' : '' }}>
            </div>
          </div>
          <div class="admin-switch-row">
            <label class="form-check-label fw-semibold small mb-0" for="is_approved">Approved Live</label>
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" role="switch" id="is_approved" name="is_approved" value="1" {{ old('is_approved', $isEdit ? $product->is_approved : true) ? 'checked' : '' }}>
            </div>
          </div>
          <hr class="my-2 border-secondary border-opacity-25">
          <div class="admin-switch-row">
            <label class="form-check-label small mb-0" for="is_featured">Hero Dock &amp; Spotlight</label>
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $isEdit ? $product->is_featured : false) ? 'checked' : '' }}>
            </div>
          </div>
          <div class="admin-switch-row">
            <label class="form-check-label small mb-0" for="is_trending">Trending Rail</label>
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" role="switch" id="is_trending" name="is_trending" value="1" {{ old('is_trending', $isEdit ? $product->is_trending : true) ? 'checked' : '' }}>
            </div>
          </div>
          <div class="admin-switch-row">
            <label class="form-check-label small mb-0" for="is_new_arrival">New Arrival Badge</label>
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" role="switch" id="is_new_arrival" name="is_new_arrival" value="1" {{ old('is_new_arrival', $isEdit ? $product->is_new_arrival : true) ? 'checked' : '' }}>
            </div>
          </div>
          <div class="admin-switch-row">
            <label class="form-check-label small mb-0" for="is_best_seller">Best Seller Highlight</label>
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" role="switch" id="is_best_seller" name="is_best_seller" value="1" {{ old('is_best_seller', $isEdit ? $product->is_best_seller : false) ? 'checked' : '' }}>
            </div>
          </div>
        </div>
      </div>

      <!-- Collections & Filter Tags -->
      <div class="card shadow-sm mb-3">
        <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center">
          <h6 class="mb-0 fw-bold d-flex align-items-center gap-2"><i class="fas fa-layer-group admin-accent-icon"></i> Collections &amp; Tags</h6>
        </div>
        <div class="card-body p-3">
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="small fw-semibold">Collections</span>
              <span class="badge bg-secondary text-white">{{ $collections->count() }}</span>
            </div>
            <div style="max-height: 130px; overflow-y: auto;">
              @forelse($collections as $collection)
                <div class="form-check mb-1">
                  <input class="form-check-input" type="checkbox" name="collections[]" value="{{ $collection->id }}" id="col_{{ $collection->id }}" {{ is_array($selectedCols) && in_array($collection->id, $selectedCols) ? 'checked' : '' }}>
                  <label class="form-check-label small" for="col_{{ $collection->id }}">{{ $collection->name }}</label>
                </div>
              @empty
                <div class="admin-hint small">No collections configured.</div>
              @endforelse
            </div>
          </div>

          <hr class="my-2 border-secondary border-opacity-25">

          <div>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="small fw-semibold">Filter Tags</span>
              <span class="badge bg-secondary text-white">{{ $tags->count() }}</span>
            </div>
            <div style="max-height: 130px; overflow-y: auto;">
              @forelse($tags as $tag)
                <div class="form-check mb-1">
                  <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag_{{ $tag->id }}" {{ is_array($selectedTagIds) && in_array($tag->id, $selectedTagIds) ? 'checked' : '' }}>
                  <label class="form-check-label small" for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
                </div>
              @empty
                <div class="admin-hint small">No tags configured.</div>
              @endforelse
            </div>
          </div>
        </div>
      </div>

      <!-- Drop Readiness Checklist + Final Submit -->
      <div class="card shadow-sm mb-3">
        <div class="card-body p-3">
          <div class="small fw-bold mb-2">Drop Readiness</div>
          <div class="jyc-check-item" id="chkTitle"><span>Product Title</span><i class="fas fa-circle-dot"></i></div>
          <div class="jyc-check-item" id="chkCategory"><span>Category Selected</span><i class="fas fa-circle-dot"></i></div>
          <div class="jyc-check-item" id="chkPrice"><span>Selling Price Set</span><i class="fas fa-circle-dot"></i></div>
          <div class="jyc-check-item mb-3" id="chkSizes"><span>Fit Sizes Checked</span><i class="fas fa-circle-dot"></i></div>

          <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">
            <i class="fas fa-save me-1"></i> {{ $isEdit ? 'Save All Changes' : 'Create & Publish Drop' }}
          </button>
        </div>
      </div>

    </div>
  </div>
</div>
