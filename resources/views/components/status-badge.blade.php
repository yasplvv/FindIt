@props(['value'])

@php
    $normalized = strtoupper((string) $value);
    $config = match ($normalized) {
        'LOST' => ['class' => 'badge-soft-lost', 'icon' => 'bi-exclamation-circle', 'label' => 'LOST'],
        'FOUND' => ['class' => 'badge-soft-found', 'icon' => 'bi-check-circle', 'label' => 'FOUND'],
        'PENDING' => ['class' => 'badge-soft-pending', 'icon' => 'bi-hourglass-split', 'label' => 'PENDING'],
        'APPROVED' => ['class' => 'badge-soft-approved', 'icon' => 'bi-patch-check', 'label' => 'APPROVED'],
        'REJECTED' => ['class' => 'badge-soft-rejected', 'icon' => 'bi-x-circle', 'label' => 'REJECTED'],
        'RETURNED' => ['class' => 'badge-soft-returned', 'icon' => 'bi-bag-check', 'label' => 'RETURNED'],
        'ARCHIVED' => ['class' => 'badge-soft-archived', 'icon' => 'bi-archive', 'label' => 'ARCHIVED'],
        'ACTIVE' => ['class' => 'badge-soft-found', 'icon' => 'bi-check-circle', 'label' => 'ACTIVE'],
        'INACTIVE' => ['class' => 'badge-soft-rejected', 'icon' => 'bi-slash-circle', 'label' => 'INACTIVE'],
        default => ['class' => 'badge-soft-archived', 'icon' => 'bi-dot', 'label' => $normalized],
    };
@endphp

<span {{ $attributes->merge(['class' => 'badge rounded-pill fw-semibold px-2 py-1 d-inline-flex align-items-center gap-1 ' . $config['class']]) }} style="font-size: 0.72rem;">
    <i class="bi {{ $config['icon'] }}"></i>
    <span>{{ $config['label'] }}</span>
</span>
