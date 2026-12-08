@php
  $statusLabels = [
    'achieved' => ['Achieved / Operational', 'Dicapai / Beroperasi'],
    'development' => ['Under development', 'Sedang Dibangunkan'],
    'implementation' => ['In implementation', 'Dalam Pelaksanaan'],
    'ongoing' => ['Ongoing', 'Sedang Berjalan'],
    'concept' => ['Proof of concept', 'Bukti Konsep'],
    'planned' => ['Planned', 'Dalam Perancangan'],
    'unconfirmed' => ['Status not confirmed', 'Status belum disahkan'],
  ];
  $statusKey = array_key_exists($status, $statusLabels) ? $status : 'unconfirmed';
  $statusLabel = $statusLabels[$statusKey][request('lang') === 'bm' ? 1 : 0];
@endphp
<span class="rating-indicator-status is-{{ $statusKey }}" title="{{ $statusLabel }}" data-indicator-status="{{ $statusKey }}">
  <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
    @switch($statusKey)
      @case('achieved')
        <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none"/><path d="m7 12 3 3 7-7" stroke="white"/>
        @break
      @case('development')
        <path d="M20 8a8 8 0 0 0-14-2L3 9m0-5v5h5m-4 7a8 8 0 0 0 14 2l3-3m0 5v-5h-5"/>
        @break
      @case('implementation')
        <path d="m10 3 4 0 1 3 3 1 3 3-2 3 0 3-3 3-3-1-3 2-3-3 0-3-2-3 3-3 3-1Z"/><circle cx="12" cy="12" r="3"/>
        @break
      @case('ongoing')
        <path d="M6 3h12M6 21h12M7 3v4l10 10v4M17 3v4L7 17v4M8 18h8"/>
        @break
      @case('concept')
        <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none"/><path d="m10 7 7 5-7 5Z" fill="white" stroke="none"/>
        @break
      @default
        <circle cx="12" cy="12" r="9"/>
    @endswitch
  </svg>
</span>
<span class="{{ ($showLabel ?? false) ? 'rating-status-label' : 'visually-hidden' }}">{{ $statusLabel }}</span>
