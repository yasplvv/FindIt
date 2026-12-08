@extends('layouts.dashboard')

@section('title', 'Report Lost Item')
@section('page_title', 'Report Lost Item')
@section('page_subtitle', 'Provide accurate details to help others recognize your missing belonging')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="saas-card p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div class="stat-card-icon" style="background-color: #fee2e2; color: #dc2626;">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0" style="color: var(--findit-navy);">Lost Item Report Form</h5>
                    <small class="text-muted">Submitted reports go through quick admin approval before appearing in the catalog.</small>
                </div>
            </div>

            <form method="POST" action="{{ route('reports.lost.store') }}" enctype="multipart/form-data" class="row g-3">
                @csrf

                <div class="col-md-7">
                    <label for="item_name" class="form-label fw-semibold small">Item Name <span class="text-danger">*</span></label>
                    <input type="text" id="item_name" name="item_name" value="{{ old('item_name') }}" class="form-control @error('item_name') is-invalid @enderror" placeholder="e.g., Wireless Earbuds Charging Case" required>
                </div>

                <div class="col-md-5">
                    <label for="category_id" class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">Select category...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="brand" class="form-label fw-semibold small">Brand <span class="text-muted">(Optional)</span></label>
                    <input type="text" id="brand" name="brand" value="{{ old('brand') }}" class="form-control @error('brand') is-invalid @enderror" placeholder="e.g., Sony, Casio, Nike">
                </div>

                <div class="col-md-4">
                    <label for="color" class="form-label fw-semibold small">Color <span class="text-danger">*</span></label>
                    <input type="text" id="color" name="color" value="{{ old('color') }}" class="form-control @error('color') is-invalid @enderror" placeholder="e.g., Navy Blue" required>
                </div>

                <div class="col-md-4">
                    <label for="report_date" class="form-label fw-semibold small">Date Lost <span class="text-danger">*</span></label>
                    <input type="date" id="report_date" name="report_date" value="{{ old('report_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="form-control @error('report_date') is-invalid @enderror" required>
                </div>

                <div class="col-12">
                    <label for="location" class="form-label fw-semibold small">Last Seen Location <span class="text-danger">*</span></label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" class="form-control @error('location') is-invalid @enderror" placeholder="e.g., Main Library 2nd Floor, Cafeteria, Physics Lab 2" required>
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold small">Description <span class="text-danger">*</span></label>
                    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Describe the item, where you last used it, and any helpful context..." required>{{ old('description') }}</textarea>
                </div>

                <div class="col-12">
                    <label for="additional_details" class="form-label fw-semibold small">Additional Identifying Details <span class="text-muted">(Optional)</span></label>
                    <textarea id="additional_details" name="additional_details" rows="2" class="form-control @error('additional_details') is-invalid @enderror" placeholder="Stickers, scratches, keychain, or protective case details...">{{ old('additional_details') }}</textarea>
                </div>

                <div class="col-12">
                    <label for="image" class="form-label fw-semibold small">Item Photo <span class="text-muted">(Optional, JPG/PNG/WebP up to 2MB)</span></label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-preview-target="lostImagePreview" class="form-control @error('image') is-invalid @enderror">
                    <img id="lostImagePreview" src="#" alt="Preview" class="mt-3 rounded-3 border d-none" style="max-height: 180px;">
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('student.dashboard') }}" class="btn btn-findit-outline">Cancel</a>
                    <button type="submit" class="btn btn-findit-primary px-4">
                        <i class="bi bi-send me-1"></i> Submit Lost Report
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
