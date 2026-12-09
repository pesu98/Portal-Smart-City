@foreach($workbookInitiatives as $system)
    @php
        $icons = ['governance' => 'display', 'economy' => 'chart-line', 'living' => 'building', 'people' => 'users', 'mobility' => 'square-parking', 'environment' => 'leaf', 'infrastructure' => 'network-wired'];
    @endphp
    <article class="il-card" data-source-id="{{ $system['source_id'] }}" data-domain="{{ $system['domain'] }}" data-year="{{ $system['year'] }}" data-status="{{ $system['status'] }}" data-featured="{{ $system['parkmax'] ? 'true' : 'false' }}" data-name="{{ $system['name'] }}">
        <div class="il-art {{ $system['domain'] }}{{ !empty($system['cover_image_url']) ? ' il-art-cover' : '' }}">
            @if(!empty($system['cover_image_url']))<img class="il-art-cover-image" src="{{ $system['cover_image_url'] }}" alt="" loading="lazy"><span class="il-art-cover-shade" aria-hidden="true"></span>@endif
            <i class="fa-solid fa-{{ $icons[$system['domain']] }}" aria-hidden="true"></i>
        </div>
        <div class="il-card-body">
            <div class="il-tags"><span class="il-domain-badge domain-{{ $system['domain'] }}">{{ $domains[$system['domain']] }}</span><span>{{ $system['status'] === 'unconfirmed' ? 'Status not confirmed' : ucfirst($system['status']) }}</span></div>
            <h3>{{ $system['name'] }}</h3>
            <p>{{ $system['description'] }}</p>
            @if($system['parkmax'])
                <a href="{{ $system['url'] }}">View Details →</a>
            @else
                @foreach($system['indicator_numbers'] as $number)
                    <a href="{{ route('indicators.show', ['number' => $number]) }}">View indicator {{ $number }} →</a>
                @endforeach
            @endif
        </div>
    </article>
@endforeach
