@extends('layouts.dashboard')

@section('title', 'Edit Report (Admin)')
@section('page_title', 'Edit Report #' . $report->id)
@section('page_subtitle', 'Update report metadata and internal administrative notes')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="saas-card p-4 p-md-5">
            <form method="POST" action="{{ route('admin.reports.update', $report) }}" enctype="multipart/form-data" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label for="item_name" class="form-label fw-semibold small">Item Name</label>
                    <input type="text" id="item_name" name="item_name" value="{{ old('item_name', $report->item_name) }}" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label for="type" class="form-label fw-semibold small">Type</label>
                    <select id="type" name="type" class="form-select" required>
                        <option value="LOST" @selected(old('type', $report->type) === 'LOST')>LOST</option>
                        <option value="FOUND" @selected(old('type', $report->type) === 'FOUND')>FOUND</option>
                    </select>
                </div>

                <div class="col-md-3">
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
                    <input type="date" id="report_date" name="report_date" value="{{ old('report_date', $report->report_date?->format('Y-m-d')) }}" class="form-control" required>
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
                    <label for="admin_note" class="form-label fw-semibold small">Internal Admin Note</label>
                    <textarea id="admin_note" name="admin_note" rows="2" class="form-control">{{ old('admin_note', $report->admin_note) }}</textarea>
                </div>

                <div class="col-12">
                    <label for="image" class="form-label fw-semibold small">Replace Photo</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-findit-outline">Cancel</a>
                    <button type="submit" class="btn btn-findit-primary px-4">Update Report</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
