<table {{ $attributes->merge(['class' => 'pajak-email-header']) }} role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%;">
    <tr>
        <td class="pajak-email-header__logo" align="left" style="font-size: 20px; font-weight: 700; line-height: 1.4; letter-spacing: -0.02em; color: #1A1F2E;">
            @isset($logo)
                {{ $logo }}
            @endisset
        </td>
        @if($tag)
            <td class="pajak-email-header__tag" align="right" style="padding-left: 16px; font-size: 14px; line-height: 1.4; color: #5D728F;">{{ $tag }}</td>
        @endif
    </tr>
</table>
