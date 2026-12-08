@extends('layouts.app')
@section('title', 'Ubah profil hewan')
@section('content')
<div class="breadcrumb"><a href="{{ route('pets.index') }}">Hewan saya</a><span>/</span><span>Ubah profil</span></div><div class="page-heading compact-heading"><div><span class="eyebrow">PROFIL SAHABAT</span><h1>Ubah profil {{ $pet->name }}</h1><p>Pastikan detail perawatan selalu sesuai.</p></div></div><section class="panel form-panel"><form method="POST" action="{{ route('pets.update', $pet) }}" class="form-stack">@csrf @method('PUT') @include('pets._form', ['pet' => $pet, 'animalTypes' => $animalTypes])<div class="form-actions"><a href="{{ route('pets.index') }}" class="button button-quiet">Batal</a><button type="submit" class="button button-primary">Simpan perubahan <span>↗</span></button></div></form></section>
@endsection
