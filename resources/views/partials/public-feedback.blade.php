@if (session('success'))
    <div class="flash flash-success" role="status"><span>✓</span> {{ session('success') }} <button type="button" aria-label="Tutup" onclick="this.parentElement.remove()">×</button></div>
@endif
@if ($errors->any())
    <div class="flash flash-error" role="alert"><span>!</span><div><strong>Periksa kembali data Anda.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div><button type="button" aria-label="Tutup" onclick="this.parentElement.remove()">×</button></div>
@endif
