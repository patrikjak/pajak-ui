@isset($icon)
    <span class="pajak-tabbar__icon">
        {{ $icon }}

        @if($dot)
            <span class="pajak-tabbar__dot" aria-hidden="true"></span>
        @endif
    </span>
@endisset

<span class="pajak-tabbar__label">{{ $label }}</span>
