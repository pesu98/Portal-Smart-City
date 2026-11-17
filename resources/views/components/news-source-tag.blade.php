@props(['source', 'domain' => null])
@if($source)
<span class="news-domain-tag news-source-tag domain-{{ isset(\App\Models\News::DOMAINS[$domain]) ? $domain : 'governance' }}">{{ $source }}</span>
@endif
