<figure class="economy-graph" data-economy-graph aria-labelledby="economy-graph-caption">
    <figcaption id="economy-graph-caption">Johor approved private investment</figcaption>
    <svg viewBox="0 0 500 260" role="img" aria-labelledby="economy-graph-title economy-graph-description">
        <title id="economy-graph-title">Johor approved private investment, 2023 to 2025</title>
        <desc id="economy-graph-description">2023: RM43.06 billion. 2024: RM48.50 billion. 2025: RM110.05 billion. Annual values in Malaysian ringgit.</desc>
        <defs>
            <linearGradient id="economy-line-colour" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0" stop-color="#91c9ef"/><stop offset="1" stop-color="#49ddc5"/>
            </linearGradient>
            <linearGradient id="economy-coin-side" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0" stop-color="#9a6b22"/><stop offset=".35" stop-color="#f5ce70"/><stop offset=".7" stop-color="#dfac46"/><stop offset="1" stop-color="#a77425"/>
            </linearGradient>
            <linearGradient id="economy-coin-top" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#fff1b5"/><stop offset="1" stop-color="#e5b64f"/>
            </linearGradient>
        </defs>
        <!-- Equal year spacing; all heights share a zero baseline and RM120B range. -->
        <g aria-hidden="true">
            <!-- Decorative coin stacks share the graph's zero baseline and value heights. -->
            @foreach([[64, 160.587, 8], [250, 153.333, 9], [436, 71.267, 21]] as [$coinX, $pointY, $coinCount])
                @php($coinPitch = (218 - $pointY - 6) / $coinCount)
                <g data-economy-stack>
                    @for($coin = 0; $coin < $coinCount; $coin++)
                        <g transform="translate({{ $coinX }} {{ 218 - $coin * $coinPitch }})">
                            <g class="economy-coin" data-economy-coin>
                                <path class="economy-coin-side" d="M-17 {{ -$coinPitch + 2.5 }} V-2.5 A17 2.5 0 0 0 17 -2.5 V{{ -$coinPitch + 2.5 }} Z"/>
                                <ellipse class="economy-coin-top" cx="0" cy="{{ -$coinPitch + 2.5 }}" rx="17" ry="2.5"/>
                                <path class="economy-coin-rim" d="M-14 -2.5 Q0 1 14 -2.5"/>
                            </g>
                        </g>
                    @endfor
                </g>
            @endforeach
            <path class="economy-graph-baseline" d="M40 218 H460"/>
            <path class="economy-graph-line" data-economy-segment pathLength="1" d="M64 160.587 C126 160.587 188 153.333 250 153.333"/>
            <path class="economy-graph-line" data-economy-segment pathLength="1" d="M250 153.333 C312 153.333 374 71.267 436 71.267"/>
            <g class="economy-graph-point" data-economy-point>

                <circle class="economy-graph-halo" cx="64" cy="160.587" r="12"/>
                <circle class="economy-graph-dot" cx="64" cy="160.587" r="5"/>
                <text class="economy-graph-value" x="64" y="137">RM43.06B</text>
            </g>
            <g class="economy-graph-point" data-economy-point>

                <circle class="economy-graph-halo" cx="250" cy="153.333" r="12"/>
                <circle class="economy-graph-dot" cx="250" cy="153.333" r="5"/>
                <text class="economy-graph-value" x="250" y="130">RM48.50B</text>
            </g>
            <g class="economy-graph-point" data-economy-point>

                <circle class="economy-graph-halo" cx="436" cy="71.267" r="12"/>
                <circle class="economy-graph-dot" cx="436" cy="71.267" r="5"/>
                <text class="economy-graph-value" x="436" y="48">RM110.05B</text>
            </g>
            <g class="economy-graph-years"><text x="64" y="246">2023</text><text x="250" y="246">2024</text><text x="436" y="246">2025</text></g>
        </g>
    </svg>
</figure>
