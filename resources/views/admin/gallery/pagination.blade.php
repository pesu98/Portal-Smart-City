<div class="admin-pagination"><span>Page {{ $albums->currentPage() }} of {{ $albums->lastPage() }}</span><nav aria-label="Album pages">
@if($albums->onFirstPage())<span aria-disabled="true">? Previous</span>@else<a href="{{ $albums->previousPageUrl() }}">? Previous</a>@endif
@foreach($albums->getUrlRange(max(1,$albums->currentPage()-2),min($albums->lastPage(),$albums->currentPage()+2)) as $number=>$url)<a href="{{ $url }}" @if($number===$albums->currentPage()) aria-current="page" @endif>{{ $number }}</a>@endforeach
@if($albums->hasMorePages())<a href="{{ $albums->nextPageUrl() }}">Next ?</a>@else<span aria-disabled="true">Next ?</span>@endif
</nav></div>
