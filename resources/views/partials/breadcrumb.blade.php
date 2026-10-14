@if(count($items) >= 2)
@php
if ($includeHome ?? false) array_unshift($items, ['Home', 'index.php']);
@endphp
<nav class="portal-breadcrumb" aria-label="Breadcrumb"><ol>
@foreach($items as $index => $item)
<li>@if($index > 0)<span class="breadcrumb-separator" aria-hidden="true">/</span>@endif
@if($loop->last)<span aria-current="page">{{ $item[0] }}</span>
@elseif(!empty($item[1]))<a href="{{ portal_url($item[1]) }}">{{ $item[0] }}</a>
@else<span>{{ $item[0] }}</span>@endif</li>
@endforeach
</ol></nav>
@endif
