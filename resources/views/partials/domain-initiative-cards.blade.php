@php
// Shared initiative cards. The existing page data remains the source of content.
@endphp
<div class="domain-initiatives">
  @php
foreach ($initiatives as $index => $item):
    [$initiative, $initiativeIcon, $initiativeDescription] = $item;
    $context = $item[3] ?? '';
@endphp
    <article class="domain-initiative">
      <div class="domain-initiative-art" aria-hidden="true"><i class="fa-solid {!! htmlspecialchars($initiativeIcon) !!}"></i><span>{!! htmlspecialchars($domainLabel) !!}</span></div>
      <div class="domain-initiative-copy">
        <div class="domain-initiative-title"><span class="governance-icon"><i class="fa-solid {!! htmlspecialchars($initiativeIcon) !!}" aria-hidden="true"></i></span><h3>{!! htmlspecialchars($initiative) !!}</h3></div>
        <p>{!! htmlspecialchars($initiativeDescription) !!}</p>
        @if(stripos($initiative, 'ParkMax') !== false)
          <a class="domain-initiative-link" href="{{ portal_url('parkmax.php') }}" aria-label="Explore ParkMax smart parking"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        @elseif($context !== '')
          <details class="domain-initiative-more"><summary>More about this initiative <span aria-hidden="true">→</span></summary><p>{!! htmlspecialchars($context) !!}</p></details>
        @endif
      </div>
    </article>
  @endforeach
</div>
