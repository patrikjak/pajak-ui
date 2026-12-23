@php
    $stepBackground = $done ? '#E8F7EF' : '#EBF0FB';
    $stepColor = $done ? '#176B3B' : '#3366CC';
@endphp

<table {{ $attributes->merge(['class' => 'pajak-email-step']) }} role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%; border-collapse: separate;">
    <tr>
        <td class="pajak-email-step__marker" width="44" valign="top" style="width: 44px; padding: 10px 0;">
            <div @class(['pajak-email-step__num', 'pajak-email-step__num--done' => $done]) style="width: 28px; height: 28px; border-radius: 14px; background: {{ $stepBackground }}; color: {{ $stepColor }}; font-size: 14px; font-weight: 600; line-height: 28px; text-align: center;">{{ $done ? '✓' : $number }}</div>
        </td>
        <td class="pajak-email-step__content" valign="top" style="padding: 12px 0 10px;">
            <div class="pajak-email-step__title" style="font-size: 16px; font-weight: 600; line-height: 1.5; color: #1A1F2E;">{{ $title }}</div>
            @isset($description)
                <div class="pajak-email-step__desc" style="font-size: 15px; line-height: 1.5; color: #5D728F;">{{ $description }}</div>
            @endisset
        </td>
    </tr>
</table>
