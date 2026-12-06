@php
    $name = is_array($service) ? ($service['name'] ?? '') : ($service->name ?? '');
    $icon = is_array($service) ? ($service['icon'] ?? 'fa-hospital') : ($service->icon ?? 'fa-hospital');
    $desc = is_array($service) ? ($service['description'] ?? '') : ($service->description ?? '');
    $slug = is_array($service) ? ($service['slug'] ?? null) : ($service->slug ?? null);
    $url = $slug ? url('/services/'.$slug) : url('/services');
@endphp
<a href="{{ $url }}" class="service-card-compact text-decoration-none d-flex flex-column h-100">
    <div class="service-card-compact__icon"><i class="fa-solid {{ $icon }}"></i></div>
    <h3 class="service-card-compact__title">{{ $name }}</h3>
    <p class="service-card-compact__desc">{{ \Illuminate\Support\Str::limit($desc, 78) }}</p>
    <span class="service-card-compact__btn mt-auto">Learn More</span>
</a>
