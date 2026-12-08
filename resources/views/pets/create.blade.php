@extends('layouts.app')
@section('title', 'Tambah profil hewan')
@section('content')
<div class="breadcrumb"><a href="{{ route('pets.index') }}">Hewan saya</a><span>/</span><span>Profil baru</span></div><div class="page-heading compact-heading"><div><span class="eyebrow">PROFIL SAHABAT</span><h1>Kenalkan hewan Anda</h1><p>Informasi ini membantu keeper menyiapkan perawatan yang sesuai.</p></div></div>
@if($animalTypes->isEmpty())<div class="empty-callout"><span class="empty-icon">✦</span><div><strong>Jenis hewan belum tersedia</strong><p>Silakan hubungi admin agar jenis hewan dapat ditambahkan sebelum membuat profil.</p></div></div>@else<section class="panel form-panel"><form method="POST" action="{{ route('pets.store') }}" class="form-stack">@csrf @include('pets._form', ['pet' => $pet, 'animalTypes' => $animalTypes])<div class="form-actions"><a href="{{ route('pets.index') }}" class="button button-quiet">Batal</a><button type="submit" class="button button-primary">Simpan profil <span>↗</span></button></div></form></section>@endif
@endsection
