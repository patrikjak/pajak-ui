@php
    $ctaBackground = $secondary ? '#ffffff' : ($color ?? '#3366CC');
    $ctaBorder = $secondary ? '#C8D2E8' : $ctaBackground;
    $ctaText = $secondary ? '#1A1F2E' : '#ffffff';
@endphp

<table {{ $attributes->merge(['class' => 'pajak-email-cta']) }} role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 28px 0; border-collapse: separate;">
    <tr>
        <td class="pajak-email-cta__cell" align="center" style="background: {{ $ctaBackground }}; border: 1px solid {{ $ctaBorder }}; border-radius: 10px; mso-padding-alt: 13px 28px;">
            <a
                href="{{ $href }}"
                @class(['pajak-email-cta__btn', 'pajak-email-cta__btn--secondary' => $secondary])
                style="display: inline-block; padding: 13px 28px; font-size: 16px; font-weight: 600; line-height: 1.25; color: {{ $ctaText }}; text-decoration: none;"
            >{{ $slot }}</a>
        </td>
    </tr>
</table>
