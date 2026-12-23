<div
    {{ $attributes->class(['pajak-field'])->merge([
        'data-pajak-otp' => '',
        'data-numeric' => $numeric ? 'true' : 'false',
        'data-autosubmit' => $autosubmit ? 'true' : 'false',
    ]) }}
>
    @include('pajak::form.partials.field-label', ['for' => $boxId(1), 'text' => $labelText(), 'labelledId' => $labelId()])

    <div class="pajak-otp" role="group" aria-labelledby="{{ $labelId() }}" @if($describedBy() !== null) aria-describedby="{{ $describedBy() }}" @endif>
        @foreach($positions() as $position)
            <input
                @class(['pajak-otp__box', "pajak-otp__box--{$size->value}", 'pajak-otp__box--error' => $hasError()])
                type="text"
                id="{{ $boxId($position) }}"
                autocomplete="{{ $position === 1 ? 'one-time-code' : 'off' }}"
                aria-label="{{ $boxLabel($position) }}"
                @if($numeric) inputmode="numeric" pattern="[0-9]*" @endif
                @if($autofocus && $position === 1) autofocus @endif
                @if($hasError()) aria-invalid="true" @endif
                @if($disabled) disabled @endif
            >
        @endforeach

        <input type="hidden" name="{{ $name }}" @if($disabled) disabled @endif>
    </div>

    @if($hasError())
        <x-pajak-form::field-message :id="$errorId()">{{ $error }}</x-pajak-form::field-message>
    @endif
</div>
