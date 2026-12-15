@extends('layouts.admin')

@section('title', 'Banner Management')

@section('content')
<div class="container-fluid py-3">

    <!-- Header & Stats Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-gold mb-1"><i class="fas fa-sliders me-2"></i>Banner Management</h3>
            <p class="text-muted small mb-0">Upload and manage hero slider banner images for the homepage.</p>
        </div>
        <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addBannerModal">
            <i class="fas fa-plus me-2"></i>Add New Banner Image
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show bg-dark text-success border-success" role="alert">
            <i class="fas fa-check-circle me-2 text-gold"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show bg-dark text-danger border-danger" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Add Banner Modal -->
    <div class="modal fade" id="addBannerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark text-white border border-info border-opacity-25 shadow-lg">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title text-gold fw-bold"><i class="fas fa-plus-circle me-2"></i>Add New Hero Banner</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-gold-light fw-bold">Desktop Banner Image <span class="text-danger">*</span></label>
                                <input type="file" name="image" class="form-control bg-secondary text-white border-0" accept="image/*" required>
                                <div class="form-text mt-1"><i class="fas fa-info-circle me-1"></i> Recommended size e.g. 1920x1080. Compressed automatically.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-gold-light fw-bold">Mobile Banner Image (Optional)</label>
                                <input type="file" name="mobile_image" class="form-control bg-secondary text-white border-0" accept="image/*">
                                <div class="form-text mt-1"><i class="fas fa-info-circle me-1"></i> Optional portrait image for mobile view.</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label text-gold-light fw-bold">Store Section <span class="text-danger">*</span></label>
                                <select name="gender" class="form-select bg-secondary text-white border-0" required>
                                    <option value="men" {{ ($defaultGender ?? 'men') === 'men' ? 'selected' : '' }}>Men</option>
                                    <option value="women" {{ ($defaultGender ?? 'men') === 'women' ? 'selected' : '' }}>Women</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label text-gold-light fw-bold">Click Target URL (Optional)</label>
                                <input type="text" name="btn_link" class="form-control bg-secondary text-white border-0" placeholder="e.g. /oversized-tees or /shirts">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label text-gold-light fw-bold">Sort Order (Sequence)</label>
                                <input type="number" name="sort_order" class="form-control bg-secondary text-white border-0" value="1" min="0">
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="add_is_active" checked>
                                    <label class="form-check-label text-light fw-semibold ms-2" for="add_is_active">
                                        Active Status (Show on Homepage)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-outline-secondary text-white" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Upload &amp; Save Banner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Banners Table Card -->
    <div class="card bg-dark text-white border-secondary shadow-sm">
        <div class="card-header bg-transparent border-secondary d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-gold fw-bold"><i class="fas fa-list me-2"></i>Banners List ({{ $banners->count() }})</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0 border-secondary">
                    <thead class="table-secondary text-gold">
                        <tr>
                            <th style="width: 70px;" class="text-center">Order</th>
                            <th style="width: 90px;" class="text-center">Section</th>
                            <th style="width: 220px;">Banner Image</th>
                            <th>Target URL Link</th>
                            <th class="text-center" style="width: 120px;">Status</th>
                            <th class="text-end" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banners as $banner)
                            <tr>
                                <td class="text-center font-monospace fw-bold text-gold fs-6">{{ $banner->sort_order }}</td>
                                <td class="text-center"><span class="badge {{ ($banner->gender ?? 'men') === 'women' ? 'bg-danger' : 'bg-primary' }}">{{ ucfirst($banner->gender ?? 'men') }}</span></td>
                                <td>
                                    <div class="rounded overflow-hidden border border-secondary" style="max-width: 200px; max-height: 100px;">
                                        <img src="{{ str_starts_with($banner->image_path, '/') ? asset($banner->image_path) : asset('/' . $banner->image_path) }}" 
                                             class="img-fluid object-fit-cover w-100" style="height: 80px;" alt="Banner">
                                    </div>
                                    @if($banner->mobile_image_path)
                                        <span class="badge bg-info text-dark mt-1" style="font-size: 0.7rem;"><i class="fas fa-mobile-alt me-1"></i> Has Mobile Image</span>
                                    @endif
                                </td>
                                <td>
                                    @if($banner->btn_link)
                                        <a href="{{ $banner->btn_link }}" target="_blank" class="text-gold text-decoration-none small">
                                            <i class="fas fa-external-link-alt me-1"></i> {{ $banner->btn_link }}
                                        </a>
                                    @else
                                        <span class="text-muted small">— No Click Link —</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.banners.toggle-status', $banner->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm border-0 {{ $banner->is_active ? 'btn-success' : 'btn-secondary' }}" title="Click to toggle status">
                                            @if($banner->is_active)
                                                <i class="fas fa-check-circle me-1"></i> Active
                                            @else
                                                <i class="fas fa-eye-slash me-1"></i> Inactive
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit Banner">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this banner?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Banner">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-images fs-1 d-block mb-3 text-secondary"></i>
                                    No banners created yet. Click <strong>Add New Banner Image</strong> to upload your first slider banner.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
