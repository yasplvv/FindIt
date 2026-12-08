@props([
    'title',
    'value',
    'icon' => 'bi-bar-chart',
    'color' => 'primary',
    'subtitle' => null,
])

@php
    $palette = match ($color) {
        'danger' => ['bg' => '#fee2e2', 'fg' => '#dc2626'],
        'success' => ['bg' => '#dcfce7', 'fg' => '#16a34a'],
        'warning' => ['bg' => '#fef3c7', 'fg' => '#d97706'],
        'navy' => ['bg' => '#e0e7ff', 'fg' => '#172554'],
        'info' => ['bg' => '#e0f2fe', 'fg' => '#0284c7'],
        default => ['bg' => '#eff6ff', 'fg' => '#2563eb'],
    };
@endphp

<div class="saas-card saas-card-hover p-3 p-md-4 h-100">
    <div class="d-flex align-items-start justify-content-between gap-3">
        <div>
            <div class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.04em;">
                {{ $title }}
            </div>
            <div class="fs-2 fw-bold lh-sm" style="color: var(--findit-navy);">
                {{ $value }}
            </div>
            @if($subtitle)
                <div class="small text-muted mt-1">{{ $subtitle }}</div>
            @endif
        </div>
        <div class="stat-card-icon" style="background-color: {{ $palette['bg'] }}; color: {{ $palette['fg'] }};">
            <i class="bi {{ $icon }}"></i>
        </div>
    </div>
</div>
