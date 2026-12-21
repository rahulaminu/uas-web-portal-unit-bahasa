@props(['status'])

@php
    $variants = [
        'open' => ['label' => 'Buka', 'class' => 'bg-teal-container text-on-teal-container'],
        'full' => ['label' => 'Penuh', 'class' => 'bg-amber-container text-on-amber-container'],
        'closed' => ['label' => 'Ditutup', 'class' => 'bg-surface-subtle text-on-surface-muted'],
    ];

    $variant = $variants[$status] ?? [
        'label' => \App\Support\Portal::statusLabel($status),
        'class' => 'bg-surface-subtle text-on-surface-muted',
    ];
@endphp

<span role="status" {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center rounded-full px-2.5 py-1 font-label text-label-md '.$variant['class']]) }}>
    {{ $variant['label'] }}
</span>
