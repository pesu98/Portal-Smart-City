@props(['domain'])
@if(isset(\App\Models\News::DOMAINS[$domain]))
<span class="news-domain-tag domain-{{ $domain }}" aria-label="Domain: {{ \App\Models\News::DOMAINS[$domain] }}">{{ \App\Models\News::DOMAINS[$domain] }}</span>
@endif
