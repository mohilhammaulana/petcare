@if($package->image)
    <img class="{{ $class ?? 'package-media' }}" src="{{ asset('storage/'.$package->image) }}" alt="Foto {{ $package->name }}" loading="lazy">
@else
    <div class="{{ $class ?? 'package-media' }} placeholder" role="img" aria-label="Foto paket belum tersedia">🐾</div>
@endif
