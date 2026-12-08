@if($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        @if($paginator->onFirstPage())<span class="muted">Sebelumnya</span>@else<a class="btn secondary" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>@endif
        @foreach($elements as $element)
            @if(is_string($element))<span class="muted">{{ $element }}</span>@endif
            @if(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $paginator->currentPage())<span class="active" aria-current="page">{{ $page }}</span>@else<a class="btn secondary" href="{{ $url }}">{{ $page }}</a>@endif
                @endforeach
            @endif
        @endforeach
        @if($paginator->hasMorePages())<a class="btn secondary" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>@else<span class="muted">Berikutnya</span>@endif
    </nav>
@endif
<p class="muted" style="margin-top:12px">{{ $paginator->total() }} paket · halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>
