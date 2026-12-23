@use('Pajak\Ui\Common\Enums\Email\EmailAccent')

@php
    $valueColor = match($accent) {
        EmailAccent::Blue => '#3366CC',
        EmailAccent::Green => '#1A7A43',
        null => '#1A1F2E',
    };
@endphp

<table {{ $attributes->merge(['class' => 'pajak-email-infocard__row']) }} role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%;">
    <tr>
        <td class="pajak-email-infocard__label" align="left" valign="top" style="padding: 6px 16px 6px 0; font-size: 15px; line-height: 1.4; color: #5D728F;">{{ $label }}</td>
        <td @class(['pajak-email-infocard__value', 'pajak-email-infocard__value--blue' => $accent === EmailAccent::Blue, 'pajak-email-infocard__value--green' => $accent === EmailAccent::Green]) align="right" valign="top" style="padding: 6px 0; font-size: 15px; font-weight: 500; line-height: 1.4; color: {{ $valueColor }};">{{ $value }}</td>
    </tr>
</table>
