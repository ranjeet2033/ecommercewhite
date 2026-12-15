@extends('layouts.admin')

@section('title', 'Homepage Video Reels')

@section('content')
<div class="container-fluid py-3">

  <div class="jyc-studio-topbar mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="fw-bold mb-1"><i class="fas fa-film admin-accent-text me-2"></i>Homepage Video Reels (Scroll Showcase)</h4>
      <p class="admin-hint small mb-0">Upload MP4/WebM reels or paste YouTube Shorts / Instagram Reel URLs to display in the scrollable homepage video strip.</p>
    </div>
    <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addReelModal">
      <i class="fas fa-plus me-2"></i>Add Video Reel
    </button>
  </div>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert admin-alert-danger alert-dismissible fade show" role="alert">
      <ul class="mb-0 ps-3 small">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="row g-4">
    @forelse($reels as $reel)
      <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <div class="card h-100 shadow-sm overflow-hidden">
          <div class="position-relative" style="aspect-ratio: 9 / 14; background: #0b0f19;">
            @if($reel->is_direct_video)
              <video src="{{ $reel->resolved_video_url }}" poster="{{ $reel->resolved_poster_url }}" muted loop playsinline preload="metadata" class="w-100 h-100" style="object-fit: cover;" onmouseover="this.play()" onmouseout="this.pause()"></video>
            @else
              <img src="{{ $reel->resolved_poster_url }}" alt="{{ $reel->title }}" class="w-100 h-100" style="object-fit: cover;">
              <div class="position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: rgba(11,15,25,0.8); color: #38bdf8; border: 1px solid rgba(56,189,248,0.5);">
                <i class="fas fa-play ms-1"></i>
              </div>
            @endif

            <div class="position-absolute top-0 start-0 end-0 p-2 d-flex justify-content-between align-items-start gap-2">
              <span class="badge bg-primary text-white text-uppercase" style="font-size: 0.65rem;">{{ strtoupper($reel->gender) }}</span>
              @if($reel->badge_text)
                <span class="badge bg-dark text-white border border-secondary border-opacity-50" style="font-size: 0.65rem;">{{ strtoupper($reel->badge_text) }}</span>
              @endif
            </div>

            <div class="position-absolute bottom-0 start-0 end-0 p-2" style="background: linear-gradient(to top, rgba(11,15,25,0.92), transparent);">
              <span class="badge {{ $reel->is_active ? 'bg-success' : 'bg-secondary' }}" style="font-size: 0.65rem;">
                {{ $reel->is_active ? 'Live on Homepage' : 'Hidden' }}
              </span>
              <span class="badge bg-dark text-white ms-1" style="font-size: 0.65rem;">#{{ $reel->sort_order }}</span>
            </div>
          </div>

          <div class="card-body d-flex flex-column">
            <h6 class="fw-bold mb-1">{{ $reel->title }}</h6>
            @if($reel->caption)
              <p class="admin-hint small mb-2">{{ \Illuminate\Support\Str::limit($reel->caption, 75) }}</p>
            @endif

            @if($reel->product)
              <div class="admin-subpanel p-2 mb-3 small d-flex align-items-center gap-2">
                <i class="fas fa-tag admin-accent-text"></i>
                <span class="text-truncate fw-semibold">{{ $reel->product->name }}</span>
              </div>
            @endif

            <div class="mt-auto d-flex justify-content-between align-items-center gap-2 pt-2 border-top border-secondary border-opacity-25">
              <form action="{{ route('admin.reels.toggle-status', $reel) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm {{ $reel->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}" title="Toggle Visibility">
                  <i class="fas {{ $reel->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                </button>
              </form>

              <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editReelModal{{ $reel->id }}">
                  <i class="fas fa-pen"></i> Edit
                </button>
                <form action="{{ route('admin.reels.destroy', $reel) }}" method="POST" onsubmit="return confirm('Delete this video reel?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Edit Modal -->
      <div class="modal fade" id="editReelModal{{ $reel->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content shadow-lg">
            <div class="modal-header">
              <h5 class="modal-title fw-bold"><i class="fas fa-pen-to-square admin-accent-text me-2"></i>Edit Video Reel</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.reels.update', $reel) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')
              <div class="modal-body">
                <div class="row g-3">
                  <div class="col-md-8">
                    <label class="form-label small fw-semibold">Reel Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ $reel->title }}" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Badge Tag</label>
                    <input type="text" name="badge_text" class="form-control" value="{{ $reel->badge_text }}" placeholder="REEL DROP">
                  </div>
                  <div class="col-md-12">
                    <label class="form-label small fw-semibold">Caption / Fit Note</label>
                    <input type="text" name="caption" class="form-control" value="{{ $reel->caption }}" placeholder="e.g. Wearing Size L • 240 GSM Oversized Fit">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Replace Video File (MP4 / WebM / MOV)</label>
                    <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm,video/quicktime">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Or Video / Shorts / Reel URL</label>
                    <input type="text" name="video_url" class="form-control" value="{{ $reel->video_path }}" placeholder="https://... or /uploads/...">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Replace Poster Image (Optional)</label>
                    <input type="file" name="poster" class="form-control" accept="image/*">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Tag Linked Product (Optional)</label>
                    <select name="product_id" class="form-select">
                      <option value="">— No Linked Product —</option>
                      @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ $reel->product_id === $prod->id ? 'selected' : '' }}>
                          {{ $prod->name }} ({{ ucfirst($prod->gender) }} · {{ $brand['currency'] }}{{ number_format($prod->price, 0) }})
                        </option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Store Section</label>
                    <select name="gender" class="form-select" required>
                      <option value="men" {{ $reel->gender === 'men' ? 'selected' : '' }}>Men</option>
                      <option value="women" {{ $reel->gender === 'women' ? 'selected' : '' }}>Women</option>
                      <option value="all" {{ $reel->gender === 'all' ? 'selected' : '' }}>Both (All)</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ $reel->sort_order }}" min="0">
                  </div>
                  <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                      <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_active_{{ $reel->id }}" {{ $reel->is_active ? 'checked' : '' }}>
                      <label class="form-check-label small fw-semibold" for="edit_active_{{ $reel->id }}">Active on Homepage</label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Save Changes</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="card p-5 text-center">
          <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width:64px; height:64px; background:rgba(37,99,235,0.12); color:#2563eb; font-size:1.6rem;">
            <i class="fas fa-clapperboard"></i>
          </div>
          <h5 class="fw-bold mb-1">No Video Reels Added Yet</h5>
          <p class="admin-hint small mb-3">Upload vertical MP4 reels or paste YouTube Shorts / Instagram Reel URLs to launch the scrollable homepage video feed.</p>
          <div>
            <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addReelModal">
              <i class="fas fa-plus me-2"></i>Upload First Reel
            </button>
          </div>
        </div>
      </div>
    @endforelse
  </div>
</div>

<!-- Add Reel Modal -->
<div class="modal fade" id="addReelModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content shadow-lg">
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><i class="fas fa-clapperboard admin-accent-text me-2"></i>Add Homepage Video Reel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.reels.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Reel Title <span class="text-danger">*</span></label>
              <input type="text" name="title" class="form-control" placeholder="e.g. 240 GSM Acid Wash Fit Check" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Badge Tag</label>
              <input type="text" name="badge_text" class="form-control" value="REEL DROP" placeholder="NEW DROP / GRWM">
            </div>
            <div class="col-md-12">
              <label class="form-label small fw-semibold">Caption / Fit Note</label>
              <input type="text" name="caption" class="form-control" placeholder="e.g. Boxy Drop-Shoulder • Model wearing Size L">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Upload Video File (MP4 / WebM / MOV)</label>
              <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm,video/quicktime">
              <div class="form-text"><i class="fas fa-info-circle me-1"></i> Best: vertical 9:16 MP4 under 50MB.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Or Paste Video / Shorts / Reel URL</label>
              <input type="text" name="video_url" class="form-control" placeholder="https://.../reel.mp4 or YouTube/IG Reel URL">
              <div class="form-text"><i class="fas fa-link me-1"></i> Direct MP4 URL auto-plays inline in scroll feed.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Poster Thumbnail (Optional)</label>
              <input type="file" name="poster" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Tag Linked Product (Shop This Look)</label>
              <select name="product_id" class="form-select">
                <option value="">— No Linked Product —</option>
                @foreach($products as $prod)
                  <option value="{{ $prod->id }}">
                    {{ $prod->name }} ({{ ucfirst($prod->gender) }} · {{ $brand['currency'] }}{{ number_format($prod->price, 0) }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Store Section <span class="text-danger">*</span></label>
              <select name="gender" class="form-select" required>
                <option value="men" {{ ($defaultGender ?? 'men') === 'men' ? 'selected' : '' }}>Men</option>
                <option value="women" {{ ($defaultGender ?? 'men') === 'women' ? 'selected' : '' }}>Women</option>
                <option value="all">Both (All)</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Sort Order</label>
              <input type="number" name="sort_order" class="form-control" value="1" min="0">
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="add_reel_active" checked>
                <label class="form-check-label small fw-semibold" for="add_reel_active">Active on Homepage</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-upload me-2"></i>Save Video Reel</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
