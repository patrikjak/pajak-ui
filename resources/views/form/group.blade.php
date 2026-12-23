<div {{ $attributes->merge(['class' => 'pajak-field-group'])->class(['pajak-field-group--inline' => $inline, 'pajak-field-group--joined' => $joined]) }}>
    {{ $slot }}
</div>
