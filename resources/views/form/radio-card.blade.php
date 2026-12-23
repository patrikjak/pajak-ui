<div class="pajak-field">
    <label @class(['pajak-radio-card', 'pajak-radio-card--disabled' => $disabled, 'pajak-radio-card--error' => $error])>
        <input
            class="pajak-radio-card__input"
            type="radio"
            name="{{ $name }}"
            id="{{ $inputId() }}"
            value="{{ $value }}"
            @if($checked) checked @endif
            @if($disabled) disabled @endif
            {{ $ariaAttributes() }}
            {{ $attributes->except(['class', 'type', 'name', 'id', 'value', 'checked', 'disabled', 'aria-describedby', 'aria-invalid']) }}
        >
        <span class="pajak-radio-card__dot" aria-hidden="true"></span>

        @if($label || $hint || $slot->isNotEmpty())
            <span class="pajak-radio-card__content">
                @isset($label)
                    <span class="pajak-radio-card__label">{{ $label }}</span>
                @endisset
                @isset($hint)
                    <span class="pajak-radio-card__hint">{{ $hint }}</span>
                @endisset
                {{ $slot }}
            </span>
        @endif
    </label>

    @if(filled($error))
        <x-pajak-form::field-message :id="$errorId()">{{ $error }}</x-pajak-form::field-message>
    @endif
</div>
