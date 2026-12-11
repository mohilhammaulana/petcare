@php
    $animalType = \Illuminate\Support\Str::lower(($package->animalType?->code ?? '').' '.($package->animalType?->name ?? ''));
    $animalImage = match (true) {
        str_contains($animalType, 'cat'), str_contains($animalType, 'kucing') => 'cat',
        str_contains($animalType, 'dog'), str_contains($animalType, 'anjing') => 'dog',
        str_contains($animalType, 'rbt'), str_contains($animalType, 'kelinci') => 'rabbit',
        default => 'pet',
    };
    $animalName = $package->animalType?->name ?? 'hewan';
@endphp

@if($package->image)
    <img class="{{ $class ?? 'package-media' }}" src="{{ asset('storage/'.$package->image) }}" alt="Foto {{ $package->name }}" loading="lazy">
@else
    <img class="{{ $class ?? 'package-media' }} animal-illustration" src="{{ asset('images/animals/'.$animalImage.'.svg') }}" alt="Ilustrasi {{ $animalName }} untuk {{ $package->name }}" loading="lazy" decoding="async">
@endif
