<div {{ $attributes->merge(['class' => 'pajak-error-page'])->class([
    "pajak-error-page--$colorKey",
    'pajak-error-page--maintenance' => $code === 503,
]) }}>
    <div class="pajak-error-page__frame">
        @isset($brand)
            <div class="pajak-error-page__brand">{{ $brand }}</div>
        @endisset

        <div class="pajak-error-page__figure" role="img" aria-label="{{ $label }}">
            <div @class(['pajak-error-page__code', "pajak-error-page__code--$ring" => $ring !== null]) aria-hidden="true">
                @foreach($digits as $position => $digit)
                    @if($digit === '0')
                        @include('pajak::common.partials.error-page-ring', [
                            'ring' => $position === $ringPosition ? $ring : null,
                        ])
                    @else
                        <span class="pajak-error-page__digit">{{ $digit }}</span>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="pajak-error-page__content">
            <h1 class="pajak-error-page__title">{{ $resolvedTitle }}</h1>
            <p class="pajak-error-page__desc">{{ $resolvedDescription }}</p>

            @isset($actions)
                <div class="pajak-error-page__actions">{{ $actions }}</div>
            @endisset
        </div>

        @isset($footer)
            <div class="pajak-error-page__footer">{{ $footer }}</div>
        @endisset
    </div>
</div>
