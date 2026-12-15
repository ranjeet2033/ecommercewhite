@extends('layouts.admin')

@section('title', 'Edit Banner')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-gold mb-1"><i class="fas fa-edit me-2"></i>Edit Banner</h3>
            <p class="text-muted small mb-0">Update target link, sequence order, active status, or replace banner images.</p>
        </div>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary text-white rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i>Back to Banners List
        </a>
    </div>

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

    <div class="card bg-dark text-white border-secondary shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label text-gold-light fw-bold">Desktop Banner Image</label>
                        <div class="mb-2">
                            <img src="{{ str_starts_with($banner->image_path, '/') ? asset($banner->image_path) : asset('/' . $banner->image_path) }}" 
                                 class="img-thumbnail bg-secondary border-secondary" style="max-height: 120px;" alt="Current Banner">
                        </div>
                        <input type="file" name="image" class="form-control bg-secondary text-white border-0" accept="image/*">
                        <div class="form-text mt-1"><i class="fas fa-info-circle me-1"></i> Leave empty to keep current image. Uploading a new image replaces it.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-gold-light fw-bold">Mobile Banner Image (Optional)</label>
                        @if($banner->mobile_image_path)
                            <div class="mb-2">
                                <img src="{{ str_starts_with($banner->mobile_image_path, '/') ? asset($banner->mobile_image_path) : asset('/' . $banner->mobile_image_path) }}" 
                                     class="img-thumbnail bg-secondary border-secondary" style="max-height: 120px;" alt="Current Mobile Banner">
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="remove_mobile_image" value="1" id="remove_mobile_check">
                                <label class="form-check-label fw-semibold text-danger small" for="remove_mobile_check">
                                    <i class="fas fa-trash-alt me-1"></i> Remove Mobile Image (Use Desktop banner on mobile as well)
                                </label>
                            </div>
                        @endif
                        <input type="file" name="mobile_image" class="form-control bg-secondary text-white border-0" accept="image/*">
                        <div class="form-text mt-1"><i class="fas fa-info-circle me-1"></i> Leave empty to keep current mobile image.</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-gold-light fw-bold">Store Section <span class="text-danger">*</span></label>
                        <select name="gender" class="form-select bg-secondary text-white border-0" required>
                            <option value="men" {{ old('gender', $banner->gender ?? 'men') === 'men' ? 'selected' : '' }}>Men</option>
                            <option value="women" {{ old('gender', $banner->gender ?? 'men') === 'women' ? 'selected' : '' }}>Women</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-gold-light fw-bold">Target Link URL (Optional)</label>
                        <input type="text" name="btn_link" class="form-control bg-secondary text-white border-0" value="{{ old('btn_link', $banner->btn_link) }}" placeholder="e.g. /oversized-tees or /shirts">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-gold-light fw-bold">Sort Order (Sequence)</label>
                        <input type="number" name="sort_order" class="form-control bg-secondary text-white border-0" value="{{ old('sort_order', $banner->sort_order) }}" min="0">
                    </div>

                    <div class="col-md-12">
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_is_active" {{ $banner->is_active ? 'checked' : '' }}>
                            <label class="form-check-label text-light fw-semibold ms-2" for="edit_is_active">
                                Active Status (Show on Homepage)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top border-secondary text-end">
                    <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary text-white me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Update Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
