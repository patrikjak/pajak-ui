@use('Pajak\Ui\Common\Enums\State')

<div class="pajak-field">
    @include('pajak::form.partials.field-label', ['for' => $inputId(), 'text' => $label])

    <label
        @class([
            'pajak-file',
            'pajak-file--error'  => $resolvedState() === State::Error,
            'pajak-file--disabled' => $disabled,
        ])
        for="{{ $inputId() }}"
        data-pajak-file
    >
        <span class="pajak-file__icon" aria-hidden="true">
            <x-heroicon-o-arrow-up-tray width="16" height="16" />
        </span>
        <span
            class="pajak-file__text"
            data-pajak-file-text
        >{{ $placeholder ?? __('pajak::ui.form.file.placeholder') }}</span>
        <input
            class="pajak-file__input"
            type="file"
            name="{{ $name }}"
            id="{{ $inputId() }}"
            @isset($accept) accept="{{ $accept }}" @endisset
            @if($disabled) disabled @endif
            data-placeholder="{{ $placeholder ?? __('pajak::ui.form.file.placeholder') }}"
            {{ $ariaAttributes() }}
            {{ $attributes->except(['class', 'type', 'name', 'id', 'accept', 'disabled', 'data-placeholder', 'aria-describedby', 'aria-invalid']) }}
        >
    </label>

    @if(filled($error))
        <x-pajak-form::field-message :id="$errorId()">{{ $error }}</x-pajak-form::field-message>
    @endif
</div>
