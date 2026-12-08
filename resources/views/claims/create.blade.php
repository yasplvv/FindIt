@extends('layouts.dashboard')

@section('title', 'Claim Item Ownership')
@section('page_title', 'Claim Item Ownership')
@section('page_subtitle', 'Submit confidential proof of ownership for administrator verification')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="saas-card p-3 p-md-4">
            <h6 class="fw-bold mb-3" style="color: var(--findit-navy);">Item Being Claimed</h6>
            <div class="rounded-3 overflow-hidden mb-3 bg-light" style="height: 180px;">
                @if($report->image)
                    <img src="{{ $report->image_url }}" alt="{{ $report->item_name }}" class="w-100 h-100" style="object-fit: cover;">
                @else
                    <div class="item-placeholder-art">
                        <i class="bi {{ $report->category?->icon ?: 'bi-box-seam' }}"></i>
                    </div>
                @endif
            </div>
            <div class="mb-2"><x-status-badge :value="$report->type" /></div>
            <h6 class="fw-bold mb-1" style="color: var(--findit-navy);">{{ $report->item_name }}</h6>
            <div class="small text-muted mb-2">{{ $report->category?->name }}</div>
            <div class="small text-muted"><i class="bi bi-geo-alt text-primary me-1"></i>{{ $report->location }}</div>
            <div class="small text-muted"><i class="bi bi-calendar3 text-primary me-1"></i>{{ $report->report_date?->format('M d, Y') }}</div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="saas-card p-4 p-md-5">
            <div class="alert alert-light border rounded-3 small mb-4">
                <i class="bi bi-shield-lock-fill text-primary me-1"></i>
                <strong>Privacy Guarantee:</strong> Your verification details and supporting photograph are strictly confidential and visible only to FindIt school administrators.
            </div>

            <form method="POST" action="{{ route('claims.store', $report) }}" enctype="multipart/form-data" class="row g-3">
                @csrf

                <div class="col-12">
                    <label for="explanation" class="form-label fw-semibold small">
                        Explanation of Ownership <span class="text-danger">*</span>
                    </label>
                    <textarea id="explanation" name="explanation" rows="4" class="form-control @error('explanation') is-invalid @enderror" placeholder="Explain when and where you lost this item and why you believe this found item belongs to you..." required>{{ old('explanation') }}</textarea>
                </div>

                <div class="col-12">
                    <label for="verification_details" class="form-label fw-semibold small">
                        Unique Identification &amp; Verification Details <span class="text-danger">*</span>
                    </label>
                    <textarea id="verification_details" name="verification_details" rows="4" class="form-control @error('verification_details') is-invalid @enderror" placeholder="Mention hidden marks, serial numbers, lockscreen wallpaper, engraved initials, contents inside, or distinctive wear..." required>{{ old('verification_details') }}</textarea>
                </div>

                <div class="col-12">
                    <label for="supporting_image" class="form-label fw-semibold small">
                        Supporting Photograph <span class="text-muted">(Optional: receipt, earlier photo with the item, etc.)</span>
                    </label>
                    <input type="file" id="supporting_image" name="supporting_image" accept="image/jpeg,image/png,image/webp" data-preview-target="claimImagePreview" class="form-control @error('supporting_image') is-invalid @enderror">
                    <img id="claimImagePreview" src="#" alt="Preview" class="mt-3 rounded-3 border d-none" style="max-height: 180px;">
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('items.show', $report) }}" class="btn btn-findit-outline">Cancel</a>
                    <button type="submit" class="btn btn-findit-primary px-4">
                        <i class="bi bi-shield-check me-1"></i> Submit Ownership Claim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
