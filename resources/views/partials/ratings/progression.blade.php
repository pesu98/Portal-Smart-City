<nav class="rating-progression" id="level-progression" aria-label="Rating level progression">
    <ol>
        @foreach($levels as $number => $item)
        <li class="{{ $number === $level ? 'is-current' : '' }}">
            <a href="{{ route('ratings.show', ['level' => $number]) }}" @if($number === $level) aria-current="page" @endif>
                <span class="rating-step-number">{{ $number }}</span><strong>{{ $item['short_title'] }}</strong>
                <small class="rating-badge {{ $number === 1 ? 'is-achieved' : 'is-neutral' }}">{{ $item['status'] }}</small>
            </a>
        </li>
        @endforeach
    </ol>
</nav>
