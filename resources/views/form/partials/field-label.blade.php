@if($text !== null)
    <label class="pajak-field__label" @isset($labelledId) id="{{ $labelledId }}" @endisset for="{{ $for }}">{{ $text }}@if($optional) <span class="pajak-field__optional">{{ __('pajak::ui.form.optional') }}</span>@endif</label>
@endif

@if($hintId() !== null)
    <span class="pajak-field__hint" id="{{ $hintId() }}">{{ $hint }}</span>
@endif
