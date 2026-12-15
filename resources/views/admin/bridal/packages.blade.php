@extends('layouts.admin')

@section('title', 'Curated Drop Packs')

@section('content')
@php
  $currentAdminSection = \App\Support\StoreGender::adminCurrent();
@endphp

<!-- Clean SaaS Top Header -->
<div class="admin-subpanel mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
      <span class="badge rounded-pill px-2 py-1 {{ $currentAdminSection === 'women' ? 'bg-danger' : ($currentAdminSection === 'men' ? 'bg-primary' : 'bg-info text-dark') }}">
        {{ strtoupper($currentAdminSection) }} SECTION
      </span>
      <span class="badge bg-secondary text-white">{{ $packages->count() }} {{ Str::plural('Pack', $packages->count()) }}</span>
    </div>
    <h4 class="fw-bold mb-1 font-display">Curated Drop Packs</h4>
    <p class="admin-hint small mb-0">
      Manage Men &amp; Women outfit bundles — updates sync immediately to the homepage Bundle &amp; Save section and <code>/drop-packs</code>.
    </p>
  </div>
  <a href="{{ route('drop-packs') }}" target="_blank" class="btn btn-outline-sky btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-2">
    <i class="fas fa-external-link-alt"></i> View Storefront Page
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if($errors->any())
  <div class="admin-alert-danger mb-4 p-3">
    <div class="d-flex align-items-center mb-1">
      <i class="fas fa-exclamation-circle me-2"></i>
      <strong>Please fix the following errors:</strong>
    </div>
    <ul class="mb-0 ps-4 small">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="row g-4">
  <!-- Add Package Form -->
  <div class="col-lg-4">
    <div class="card shadow-sm mb-0">
      <div class="card-header py-3 d-flex align-items-center gap-2">
        <i class="fas fa-plus-circle admin-accent-icon"></i>
        <h5 class="mb-0 fw-bold">Add Drop Pack</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.drop-packs.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Package Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. Campus Drip Combo">
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <label for="pack_gender" class="form-label fw-semibold">Store Section <span class="text-danger">*</span></label>
              <select class="form-select" name="gender" id="pack_gender" required>
                <option value="men" {{ old('gender', $defaultGender ?? 'men') === 'men' ? 'selected' : '' }}>Men</option>
                <option value="women" {{ old('gender', $defaultGender ?? 'men') === 'women' ? 'selected' : '' }}>Women</option>
              </select>
            </div>
            <div class="col-6">
              <label for="price" class="form-label fw-semibold">Bundle Price <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text">₹</span>
                <input type="number" step="0.01" min="0" class="form-control" name="price" id="price" value="{{ old('price') }}" required placeholder="2499">
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label for="image" class="form-label fw-semibold">Package Cover Image</label>
            <input type="file" class="form-control" name="image" id="image" accept="image/*">
            <small class="admin-hint d-block mt-1">Recommended 4:3 or 3:4 studio photo (JPEG, PNG, WEBP).</small>
            <div id="createPackPreviewWrap" class="mt-2 d-none">
              <img id="createPackPreviewImg" src="" alt="Preview" class="rounded-3 border border-secondary border-opacity-25 w-100" style="height: 140px; object-fit: cover; object-position: top center;">
            </div>
          </div>

          <div class="mb-3">
            <label for="features" class="form-label fw-semibold">Key Features</label>
            <textarea class="form-control" name="features" id="features" rows="2" placeholder="Cuban Shirt, Oversized Tee, Baggy Cargo">{{ old('features') }}</textarea>
            <small class="admin-hint d-block mt-1">Separate bundle items with commas.</small>
          </div>

          <div class="mb-3">
            <label for="description" class="form-label fw-semibold">Description</label>
            <textarea class="form-control" name="description" id="description" rows="2" placeholder="Complete outfit bundle curated by {{ $brand['name'] }}...">{{ old('description') }}</textarea>
          </div>

          <div class="admin-subpanel p-2 mb-3">
            <div class="admin-switch-row">
              <label class="form-check-label fw-semibold small mb-0" for="create_pack_active">Active on Storefront</label>
              <div class="form-check form-switch m-0">
                <input type="checkbox" class="form-check-input" role="switch" name="is_active" id="create_pack_active" value="1" checked>
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-primary rounded-pill w-100 fw-bold py-2 shadow-sm">
            <i class="fas fa-plus me-1"></i> Create Drop Pack
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Packages List -->
  <div class="col-lg-8">
    <div class="card shadow-sm mb-0">
      <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
          <i class="fas fa-boxes-packing admin-accent-icon"></i>
          <h5 class="mb-0 fw-bold">Active Drop Packs</h5>
        </div>
        <span class="admin-hint small">Showing {{ $packages->count() }} packs</span>
      </div>
      <div class="card-body">
        <div class="row row-cols-1 row-cols-md-2 g-3">
          @forelse($packages as $package)
            @php
              $fallbackImage = ($package->gender ?? 'men') === 'women' ? 'images/women_hero_studio.jpg' : 'images/hero_studio_2.jpg';
              $imageSrc = $package->image
                  ? (str_starts_with($package->image, '/') || str_starts_with($package->image, 'http') ? asset($package->image) : asset('/' . ltrim($package->image, '/')))
                  : asset($fallbackImage);
            @endphp

            <div class="col">
              <div class="card admin-media-card h-100 shadow-sm position-relative overflow-hidden mb-0">
                <!-- Package Image Display -->
                <div style="height: 195px; overflow: hidden; position: relative; background: #0f172a;">
                  <img src="{{ $imageSrc }}" alt="{{ $package->name }}" style="width:100%; height:100%; object-fit:cover; object-position:center top;">
                  <span class="position-absolute top-0 start-0 m-2 badge rounded-pill {{ ($package->gender ?? 'men') === 'women' ? 'bg-danger' : 'bg-primary' }}">
                    {{ ucfirst($package->gender ?? 'men') }}
                  </span>
                  <div class="position-absolute top-0 end-0 m-2 px-3 py-1 rounded-pill small fw-bold shadow-sm" style="background: rgba(15, 23, 42, 0.9); color: #ffffff; border: 1px solid rgba(255,255,255,0.16);">
                    ₹{{ number_format($package->price, 0) }}
                  </div>
                </div>

                <div class="card-body p-3">
                  <h5 class="card-title fw-bold mb-1">{{ $package->name }}</h5>
                  @if($package->description)
                    <p class="admin-hint small mb-3">{{ $package->description }}</p>
                  @endif
                  @if(is_array($package->features) && count($package->features) > 0)
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-1">
                      @foreach($package->features as $feature)
                        <li class="d-flex align-items-start gap-2">
                          <i class="fas fa-check-circle admin-accent-icon mt-1" style="font-size: 0.78rem;"></i>
                          <span>{{ $feature }}</span>
                        </li>
                      @endforeach
                    </ul>
                  @endif
                </div>

                <div class="card-footer bg-transparent border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center p-3">
                  <span class="badge rounded-pill px-3 py-1 {{ $package->is_active ? 'bg-success text-white' : 'bg-danger text-white' }}">
                    {{ $package->is_active ? 'Active' : 'Inactive' }}
                  </span>
                  <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-sky rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#editModal{{ $package->id }}" title="Edit Package">
                      <i class="fas fa-pen me-1"></i> Edit
                    </button>
                    <form action="{{ route('admin.drop-packs.destroy', $package->id) }}" method="POST" onsubmit="return confirm('Delete this drop pack permanently?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Delete Package">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <!-- Theme-Adaptive Edit Modal -->
            <div class="modal fade" id="editModal{{ $package->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $package->id }}" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg">
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="editModalLabel{{ $package->id }}">
                      <i class="fas fa-edit admin-accent-icon"></i> Edit {{ $package->name }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <form action="{{ route('admin.drop-packs.update', $package->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                      <div class="mb-3">
                        <label for="edit_name{{ $package->id }}" class="form-label fw-semibold">Package Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="edit_name{{ $package->id }}" value="{{ $package->name }}" required>
                      </div>
                      <div class="row g-2 mb-3">
                        <div class="col-6">
                          <label for="edit_gender{{ $package->id }}" class="form-label fw-semibold">Store Section <span class="text-danger">*</span></label>
                          <select class="form-select" name="gender" id="edit_gender{{ $package->id }}" required>
                            <option value="men" {{ ($package->gender ?? 'men') === 'men' ? 'selected' : '' }}>Men</option>
                            <option value="women" {{ ($package->gender ?? 'men') === 'women' ? 'selected' : '' }}>Women</option>
                          </select>
                        </div>
                        <div class="col-6">
                          <label for="edit_price{{ $package->id }}" class="form-label fw-semibold">Price (₹) <span class="text-danger">*</span></label>
                          <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" step="0.01" min="0" class="form-control" name="price" id="edit_price{{ $package->id }}" value="{{ $package->price }}" required>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <label for="edit_image{{ $package->id }}" class="form-label fw-semibold">Update Cover Image</label>
                        <input type="file" class="form-control" name="image" id="edit_image{{ $package->id }}" accept="image/*">
                        <div class="d-flex align-items-center gap-2 mt-2">
                          <img src="{{ $imageSrc }}" alt="{{ $package->name }}" class="rounded border border-secondary border-opacity-25" style="width: 48px; height: 48px; object-fit: cover;">
                          <small class="admin-hint">{{ $package->image ?: 'Using default studio banner' }}</small>
                        </div>
                      </div>
                      <div class="mb-3">
                        <label for="edit_features{{ $package->id }}" class="form-label fw-semibold">Key Features (comma separated)</label>
                        <textarea class="form-control" name="features" id="edit_features{{ $package->id }}" rows="2">{{ is_array($package->features) ? implode(', ', $package->features) : '' }}</textarea>
                      </div>
                      <div class="mb-3">
                        <label for="edit_description{{ $package->id }}" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" name="description" id="edit_description{{ $package->id }}" rows="2">{{ $package->description }}</textarea>
                      </div>
                      <div class="admin-subpanel p-2">
                        <div class="admin-switch-row">
                          <label class="form-check-label fw-semibold small mb-0" for="edit_active{{ $package->id }}">Active on Storefront</label>
                          <div class="form-check form-switch m-0">
                            <input type="checkbox" class="form-check-input" role="switch" name="is_active" id="edit_active{{ $package->id }}" value="1" {{ $package->is_active ? 'checked' : '' }}>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                      <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4">Save Changes</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          @empty
            <div class="col-12 text-center py-5">
              <i class="fas fa-box-open fa-3x admin-hint mb-3"></i>
              <p class="admin-hint mb-0">No streetwear drop packs created for this section yet.</p>
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $('#image').on('change', function(e) {
    var file = e.target.files && e.target.files[0];
    if (file) {
      var reader = new FileReader();
      reader.onload = function(ev) {
        $('#createPackPreviewImg').attr('src', ev.target.result);
        $('#createPackPreviewWrap').removeClass('d-none');
      };
      reader.readAsDataURL(file);
    } else {
      $('#createPackPreviewWrap').addClass('d-none');
    }
  });
</script>
@endpush
