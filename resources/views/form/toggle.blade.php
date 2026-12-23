<div @class(['pajak-field', 'pajak-field--option' => !$row])>
    <label @class(['pajak-toggle', "pajak-toggle--{$size->value}", 'pajak-toggle--disabled' => $disabled, 'pajak-toggle--error' => $error, 'pajak-toggle--row' => $row, 'pajak-toggle--with-desc' => $description])>
        <input
            class="pajak-toggle__input"
            type="checkbox"
            name="{{ $name }}"
            id="{{ $inputId() }}"
            role="switch"
            aria-checked="{{ $checked ? 'true' : 'false' }}"
            @if($checked) checked @endif
            @if($disabled) disabled @endif
            {{ $ariaAttributes() }}
            {{ $attributes->except(['class', 'type', 'name', 'id', 'role', 'aria-checked', 'checked', 'disabled', 'aria-describedby', 'aria-invalid']) }}
        >
        <span class="pajak-toggle__track" aria-hidden="true">
            <span class="pajak-toggle__thumb"></span>
        </span>

        @isset($description)
            <span class="pajak-toggle__content">
                @isset($label)
                    <span class="pajak-toggle__label">{{ $label }}</span>
                @endisset
                <span class="pajak-toggle__description">{{ $description }}</span>
            </span>
        @elseif(isset($label))
            <span class="pajak-toggle__label">{{ $label }}</span>
        @endisset

        {{ $slot }}
    </label>

    @if(filled($error))
        <x-pajak-form::field-message :id="$errorId()">{{ $error }}</x-pajak-form::field-message>
    @endif
</div>
