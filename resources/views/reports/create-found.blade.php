@extends('layouts.dashboard')

@section('title', 'Report Found Item')
@section('page_title', 'Report Found Item')
@section('page_subtitle', 'Log an item you discovered on campus so its owner can claim it')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        @if($matchedReport)
            <div class="alert alert-info border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-link-45deg fs-4"></i>
                <div>
                    Reporting a potential match for lost item: <strong>{{ $matchedReport->item_name }}</strong>. We pre-filled key attributes below—please verify with what you actually found.
                </div>
            </div>
        @endif

        <div class="saas-card p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div class="stat-card-icon" style="background-color: #dcfce7; color: #16a34a;">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0" style="color: var(--findit-navy);">Found Item Report Form</h5>
                    <small class="text-muted">Please hand physical items to Student Affairs for safekeeping once submitted.</small>
                </div>
            </div>

            <form method="POST" action="{{ route('reports.found.store') }}" enctype="multipart/form-data" class="row g-3">
                @csrf

                <div class="col-md-7">
                    <label for="item_name" class="form-label fw-semibold small">Item Name <span class="text-danger">*</span></label>
                    <input type="text" id="item_name" name="item_name" value="{{ old('item_name', $matchedReport?->item_name) }}" class="form-control @error('item_name') is-invalid @enderror" placeholder="e.g., Hydro Flask Insulated Tumbler" required>
                </div>

                <div class="col-md-5">
                    <label for="category_id" class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">Select category...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $matchedReport?->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="brand" class="form-label fw-semibold small">Brand <span class="text-muted">(Optional)</span></label>
                    <input type="text" id="brand" name="brand" value="{{ old('brand', $matchedReport?->brand) }}" class="form-control @error('brand') is-invalid @enderror" placeholder="e.g., Casio, Apple, Fossil">
                </div>

                <div class="col-md-4">
                    <label for="color" class="form-label fw-semibold small">Color <span class="text-danger">*</span></label>
                    <input type="text" id="color" name="color" value="{{ old('color', $matchedReport?->color) }}" class="form-control @error('color') is-invalid @enderror" placeholder="e.g., Black" required>
                </div>

                <div class="col-md-4">
                    <label for="report_date" class="form-label fw-semibold small">Date Found <span class="text-danger">*</span></label>
                    <input type="date" id="report_date" name="report_date" value="{{ old('report_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="form-control @error('report_date') is-invalid @enderror" required>
                </div>

                <div class="col-12">
                    <label for="location" class="form-label fw-semibold small">Found Location <span class="text-danger">*</span></label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" class="form-control @error('location') is-invalid @enderror" placeholder="e.g., Gymnasium Bench, Computer Lab A" required>
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold small">Description <span class="text-danger">*</span></label>
                    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Describe the found item clearly while keeping secret ownership identifiers safe if needed..." required>{{ old('description') }}</textarea>
                </div>

                <div class="col-12">
                    <label for="additional_details" class="form-label fw-semibold small">Additional Notes <span class="text-muted">(Optional)</span></label>
                    <textarea id="additional_details" name="additional_details" rows="2" class="form-control @error('additional_details') is-invalid @enderror" placeholder="Where you turned the item in (e.g., handed to Student Affairs)...">{{ old('additional_details') }}</textarea>
                </div>

                <div class="col-12">
                    <label for="image" class="form-label fw-semibold small">Item Photo <span class="text-muted">(JPG/PNG/WebP up to 2MB)</span></label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-preview-target="foundImagePreview" class="form-control @error('image') is-invalid @enderror">
                    <img id="foundImagePreview" src="#" alt="Preview" class="mt-3 rounded-3 border d-none" style="max-height: 180px;">
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('student.dashboard') }}" class="btn btn-findit-outline">Cancel</a>
                    <button type="submit" class="btn btn-findit-primary px-4">
                        <i class="bi bi-check2-circle me-1"></i> Submit Found Report
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
