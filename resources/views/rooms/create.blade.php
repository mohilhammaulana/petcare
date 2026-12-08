@extends('layouts.app')
@section('title', 'Tambah kamar')
@section('content')
<div class="breadcrumb"><a href="{{ route('rooms.index') }}">Kamar penitipan</a><span>/</span><span>Tambah kamar</span></div><div class="page-heading compact-heading"><div><span class="eyebrow">RUANG ISTIRAHAT</span><h1>Tambah kamar</h1><p>Masukkan identitas dan status kamar.</p></div></div><section class="panel form-panel"><form method="POST" action="{{ route('rooms.store') }}" class="form-stack">@csrf @include('rooms._form', ['room' => $room])<div class="form-actions"><a href="{{ route('rooms.index') }}" class="button button-quiet">Batal</a><button type="submit" class="button button-primary">Simpan kamar <span>↗</span></button></div></form></section>
@endsection
