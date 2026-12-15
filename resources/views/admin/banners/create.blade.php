@extends('layouts.admin')

@section('title', 'Add New Banner')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-gold mb-1"><i class="fas fa-plus-circle me-2"></i>Add New Banner</h3>
            <p class="text-muted small mb-0">Upload desktop and optional mobile banner image for hero slider.</p>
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
            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label text-gold-light fw-bold">Desktop Banner Image <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control bg-secondary text-white border-0" accept="image/*" required>
                        <div class="form-text mt-1"><i class="fas fa-info-circle me-1"></i> Recommended size e.g. 1920x1080. Auto-compressed.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-gold-light fw-bold">Mobile Banner Image (Optional)</label>
                        <input type="file" name="mobile_image" class="form-control bg-secondary text-white border-0" accept="image/*">
                        <div class="form-text mt-1"><i class="fas fa-info-circle me-1"></i> Optional mobile portrait version (e.g. 800x1000).</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-gold-light fw-bold">Store Section <span class="text-danger">*</span></label>
                        <select name="gender" class="form-select bg-secondary text-white border-0" required>
                            <option value="men" {{ old('gender', $defaultGender ?? 'men') === 'men' ? 'selected' : '' }}>Men</option>
                            <option value="women" {{ old('gender', $defaultGender ?? 'men') === 'women' ? 'selected' : '' }}>Women</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-gold-light fw-bold">Target Link URL (Optional)</label>
                        <input type="text" name="btn_link" class="form-control bg-secondary text-white border-0" value="{{ old('btn_link') }}" placeholder="e.g. /oversized-tees or /shirts">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-gold-light fw-bold">Sort Order (Sequence)</label>
                        <input type="number" name="sort_order" class="form-control bg-secondary text-white border-0" value="{{ old('sort_order', 1) }}" min="0">
                    </div>

                    <div class="col-md-12">
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="create_is_active" checked>
                            <label class="form-check-label text-light fw-semibold ms-2" for="create_is_active">
                                Active Status (Show on Homepage)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top border-secondary text-end">
                    <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary text-white me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Upload &amp; Save Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
