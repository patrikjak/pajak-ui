<div class="pajak-field pajak-field--option">
    <label @class(['pajak-radio', 'pajak-radio--disabled' => $disabled, 'pajak-radio--with-desc' => $description, 'pajak-radio--error' => $error !== null])>
        <input
            class="pajak-radio__input"
            type="radio"
            name="{{ $name }}"
            id="{{ $inputId() }}"
            value="{{ $value }}"
            @if($checked) checked @endif
            @if($disabled) disabled @endif
            {{ $ariaAttributes() }}
            {{ $attributes->except(['class', 'type', 'name', 'id', 'value', 'checked', 'disabled', 'aria-describedby', 'aria-invalid']) }}
        >
        <span class="pajak-radio__dot" aria-hidden="true"></span>

        @isset($label)
            <span class="pajak-radio__content">
                <span class="pajak-radio__label">{{ $label }}</span>
                @isset($description)
                    <span class="pajak-radio__description">{{ $description }}</span>
                @endisset
            </span>
        @endisset

        {{ $slot }}
    </label>

    @if(filled($error))
        <x-pajak-form::field-message :id="$errorId()">{{ $error }}</x-pajak-form::field-message>
    @endif
</div>
