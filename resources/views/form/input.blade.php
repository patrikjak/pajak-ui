<div class="pajak-field">
    @include('pajak::form.partials.field-label', ['for' => $inputId(), 'text' => $labelText()])

    <div @class(['pajak-input-wrap', "pajak-input-wrap--$size->value", 'pajak-input-wrap--has-icon' => isset($icon) && $icon->isNotEmpty(), 'pajak-input-wrap--affixed' => filled($prefix) || filled($suffix)])>
        @isset($icon)
            <span class="pajak-input-wrap__icon" aria-hidden="true">
                {{ $icon }}
            </span>
        @endisset

        @if(filled($prefix))
            <label class="pajak-input-wrap__affix" for="{{ $inputId() }}">{{ $prefix }}</label>
        @endif

        <input
            @class(['pajak-input', "pajak-input--{$size->value}", "pajak-input--{$resolvedState()->value}"])
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $inputId() }}"
            @isset($placeholder) placeholder="{{ $placeholder }}" @endisset
            @isset($value) value="{{ $value }}" @endisset
            @isset($autocomplete) autocomplete="{{ $autocomplete }}" @endisset
            @isset($pattern) pattern="{{ $pattern }}" @endisset
            @if($disabled) disabled @endif
            {{ $ariaAttributes() }}
            {{ $attributes->except(['class', 'type', 'name', 'id', 'placeholder', 'value', 'disabled', 'autocomplete', 'pattern', 'aria-describedby', 'aria-invalid']) }}
        >

        @if(filled($suffix))
            <label class="pajak-input-wrap__affix" for="{{ $inputId() }}">{{ $suffix }}</label>
        @endif
    </div>

    @if(filled($error))
        <x-pajak-form::field-message :id="$errorId()">{{ $error }}</x-pajak-form::field-message>
    @endif
</div>
