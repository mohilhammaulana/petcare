@extends('layouts.app')
@section('title', 'Ubah jenis hewan')
@section('content')
<div class="breadcrumb"><a href="{{ route('animal-types.index') }}">Jenis hewan</a><span>/</span><span>Ubah data</span></div><div class="page-heading compact-heading"><div><span class="eyebrow">KATALOG PENITIPAN</span><h1>Ubah jenis hewan</h1><p>Perbarui detail {{ $animalType->name }}.</p></div></div>
<section class="panel form-panel"><form method="POST" action="{{ route('animal-types.update', $animalType) }}" class="form-stack">@csrf @method('PUT') @include('animal-types._form', ['animalType' => $animalType])<div class="form-actions"><a href="{{ route('animal-types.index') }}" class="button button-quiet">Batal</a><button type="submit" class="button button-primary">Simpan perubahan <span>↗</span></button></div></form></section>
@endsection
