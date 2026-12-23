<div class="pajak-field">
    @include('pajak::form.partials.field-label', ['for' => $inputId(), 'text' => $labelText()])

    <textarea
        @class(['pajak-textarea', "pajak-textarea--{$resolvedState()->value}"])
        name="{{ $name }}"
        id="{{ $inputId() }}"
        @isset($placeholder) placeholder="{{ $placeholder }}" @endisset
        rows="{{ $rows }}"
        @if($disabled) disabled @endif
        {{ $ariaAttributes() }}
        {{ $attributes->except(['class', 'name', 'id', 'placeholder', 'rows', 'disabled', 'aria-describedby', 'aria-invalid']) }}
    >{{ $value }}</textarea>

    @if(filled($error))
        <x-pajak-form::field-message :id="$errorId()">{{ $error }}</x-pajak-form::field-message>
    @endif
</div>
