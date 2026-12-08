@extends('layouts.packages')
@section('title', 'Jenis hewan')
@section('content')
<div class="heading"><div><p class="eyebrow">Data master M2</p><h1>Jenis hewan</h1><p class="muted">Kelola jenis hewan yang dipakai oleh kamar dan paket PetCare.</p></div><a class="btn" href="{{ route('admin.animal-types.create') }}">+ Tambah jenis hewan</a></div>
<div class="panel">
    <form class="searchbar" action="{{ route('admin.animal-types.index') }}" method="GET"><label class="sr-only" for="search-type">Cari jenis hewan</label><input id="search-type" name="search" type="search" maxlength="100" value="{{ $search }}" placeholder="Cari kode atau nama"><button class="btn" type="submit">Cari</button>@if($search)<a class="btn secondary" href="{{ route('admin.animal-types.index') }}">Reset</a>@endif</form>
    <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Jenis hewan</th><th>Deskripsi</th><th>Paket</th><th>Kamar</th><th>Aksi</th></tr></thead><tbody>
    @forelse($animalTypes as $type)<tr><td><span class="code-chip">{{ $type->code }}</span></td><td><strong>{{ $type->name }}</strong></td><td class="preserve">{{ $type->description ?: '—' }}</td><td>{{ $type->care_packages_count }}</td><td>{{ $type->rooms_count }}</td><td><div class="actions"><a class="btn secondary" href="{{ route('admin.animal-types.edit', $type) }}">Edit</a><form method="POST" action="{{ route('admin.animal-types.destroy', $type) }}" onsubmit="return confirm('Hapus jenis hewan {{ $type->name }}?')">@csrf @method('DELETE')<button class="btn danger" type="submit">Hapus</button></form></div></td></tr>
    @empty<tr><td colspan="6" class="empty-cell">Belum ada jenis hewan.</td></tr>@endforelse
    </tbody></table></div><div class="pagination">{{ $animalTypes->links() }}</div><p class="muted">{{ $animalTypes->total() }} jenis hewan ditemukan.</p>
</div>
@endsection