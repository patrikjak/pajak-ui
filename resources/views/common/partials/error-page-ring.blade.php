<span @class(['pajak-error-page__ring', "pajak-error-page__ring--$ring" => $ring !== null])>
    <svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="23" focusable="false">
        @switch($ring)
            @case('hanging')
                <g class="pajak-error-page__swing">
                    <g class="pajak-error-page__push">
                        <line x1="50" y1="-1200" x2="50" y2="2" stroke-width="2.5" />
                        <circle cx="50" cy="50" r="38.5" />
                    </g>
                </g>
                @break
            @case('broken')
                <path class="pajak-error-page__half pajak-error-page__half--left" d="M63.2 13.8A38.5 38.5 0 1 0 36.8 86.2" />
                <path class="pajak-error-page__half pajak-error-page__half--right" d="M63.2 13.8A38.5 38.5 0 0 1 36.8 86.2" />
                @break
            @case('closed')
                <circle cx="50" cy="50" r="38.5" />
                <line class="pajak-error-page__bar" x1="20" y1="50" x2="80" y2="50" stroke-width="19" />
                @break
            @case('spent')
            @case('redrawn')
                <circle class="pajak-error-page__track" cx="50" cy="50" r="38.5" />
                <circle class="pajak-error-page__arc" cx="50" cy="50" r="38.5" pathLength="100" />
                @break
            @default
                <circle cx="50" cy="50" r="38.5" />
        @endswitch
    </svg>
</span>
