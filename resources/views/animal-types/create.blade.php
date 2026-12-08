@extends('layouts.app')
@section('title', 'Tambah jenis hewan')
@section('content')
<div class="breadcrumb"><a href="{{ route('animal-types.index') }}">Jenis hewan</a><span>/</span><span>Tambah jenis</span></div><div class="page-heading compact-heading"><div><span class="eyebrow">KATALOG PENITIPAN</span><h1>Tambah jenis hewan</h1><p>Masukkan kode dan detail jenis hewan baru.</p></div></div>
<section class="panel form-panel"><form method="POST" action="{{ route('animal-types.store') }}" class="form-stack">@csrf @include('animal-types._form', ['animalType' => $animalType])<div class="form-actions"><a href="{{ route('animal-types.index') }}" class="button button-quiet">Batal</a><button type="submit" class="button button-primary">Simpan jenis <span>↗</span></button></div></form></section>
@endsection
