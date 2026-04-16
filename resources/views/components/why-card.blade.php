@props([
    'title',
    'description' => 'It is a long established fact that reader will be distracted.',
    'image',
    'alt' => '',
    'icon' => 'icofont-medical-sign',
    'slug' => null,
])

@php
    $slugMap = [
        'Knee Injury' => 'knee-injury',
        'Ankle Fracture' => 'ankle-fracture',
        'Ligament Sprain' => 'ligament-sprain',
    ];
    $serviceSlug = $slug ?? ($slugMap[$title] ?? null);
    $serviceUrl = $serviceSlug ? route('services.show', $serviceSlug) : route('landing') . '#why-choose';
@endphp

<div class="service-item mb-4">
    <div class="icon d-flex align-items-center mb-3">
        <i class="{{ $icon }} text-lg"></i>
        <h4 class="mt-3 mb-3 ml-3"><a href="{{ $serviceUrl }}">{{ $title }}</a></h4>
    </div>
    <div class="content">
        <p class="mb-4">{{ $description }}</p>
        <img src="{{ asset($image) }}" alt="{{ $alt }}" class="img-fluid">
    </div>
</div>


