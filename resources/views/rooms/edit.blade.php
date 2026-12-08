@extends('layouts.app')
@section('title', 'Ubah kamar')
@section('content')
<div class="breadcrumb"><a href="{{ route('rooms.index') }}">Kamar penitipan</a><span>/</span><span>Ubah data</span></div><div class="page-heading compact-heading"><div><span class="eyebrow">RUANG ISTIRAHAT</span><h1>Ubah kamar</h1><p>Perbarui data {{ $room->name }}.</p></div></div><section class="panel form-panel"><form method="POST" action="{{ route('rooms.update', $room) }}" class="form-stack">@csrf @method('PUT') @include('rooms._form', ['room' => $room])<div class="form-actions"><a href="{{ route('rooms.index') }}" class="button button-quiet">Batal</a><button type="submit" class="button button-primary">Simpan perubahan <span>↗</span></button></div></form></section>
@endsection
