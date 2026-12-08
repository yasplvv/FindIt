@extends('layouts.dashboard')

@section('title', 'Edit Report')
@section('page_title', 'Edit Report')
@section('page_subtitle', 'Update details for your submitted item report')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="saas-card p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <x-status-badge :value="$report->type" />
                    <x-status-badge :value="$report->status" />
                </div>
                <a href="{{ route('reports.my') }}" class="btn btn-findit-outline btn-sm">Back to My Reports</a>
            </div>

            @if($report->status === 'REJECTED')
                <div class="alert alert-warning border-0 rounded-3 small mb-4">
                    <i class="bi bi-info-circle me-1"></i>
                    Updating this rejected report will resubmit it to administrators for review.
                </div>
            @endif

            <form method="POST" action="{{ route('reports.update', $report) }}" enctype="multipart/form-data" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-7">
                    <label for="item_name" class="form-label fw-semibold small">Item Name</label>
                    <input type="text" id="item_name" name="item_name" value="{{ old('item_name', $report->item_name) }}" class="form-control" required>
                </div>

                <div class="col-md-5">
                    <label for="category_id" class="form-label fw-semibold small">Category</label>
                    <select id="category_id" name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $report->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="brand" class="form-label fw-semibold small">Brand</label>
                    <input type="text" id="brand" name="brand" value="{{ old('brand', $report->brand) }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <label for="color" class="form-label fw-semibold small">Color</label>
                    <input type="text" id="color" name="color" value="{{ old('color', $report->color) }}" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label for="report_date" class="form-label fw-semibold small">Date</label>
                    <input type="date" id="report_date" name="report_date" value="{{ old('report_date', $report->report_date?->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="form-control" required>
                </div>

                <div class="col-12">
                    <label for="location" class="form-label fw-semibold small">Location</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $report->location) }}" class="form-control" required>
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold small">Description</label>
                    <textarea id="description" name="description" rows="4" class="form-control" required>{{ old('description', $report->description) }}</textarea>
                </div>

                <div class="col-12">
                    <label for="additional_details" class="form-label fw-semibold small">Additional Details</label>
                    <textarea id="additional_details" name="additional_details" rows="2" class="form-control">{{ old('additional_details', $report->additional_details) }}</textarea>
                </div>

                <div class="col-12">
                    <label for="image" class="form-label fw-semibold small">Replace Photo <span class="text-muted">(Optional)</span></label>
                    @if($report->image)
                        <div class="mb-2">
                            <img src="{{ $report->image_url }}" alt="{{ $report->item_name }}" class="rounded-3 border" style="max-height: 140px;">
                        </div>
                    @endif
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-preview-target="editImagePreview" class="form-control">
                    <img id="editImagePreview" src="#" alt="Preview" class="mt-2 rounded-3 border d-none" style="max-height: 150px;">
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('reports.my') }}" class="btn btn-findit-outline">Cancel</a>
                    <button type="submit" class="btn btn-findit-primary px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
