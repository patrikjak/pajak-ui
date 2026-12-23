<table {{ $attributes->merge(['class' => 'pajak-email-infocard']) }} role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%; margin: 24px 0; background: #F7F9FF; border-radius: 12px; border-collapse: separate;">
    <tr>
        <td class="pajak-email-infocard__inner" style="padding: 20px 24px;">
            @isset($title)
                <div class="pajak-email-infocard__title" style="margin: 0 0 8px; font-size: 15px; font-weight: 600; line-height: 1.4; color: #1A1F2E;">{{ $title }}</div>
            @endisset

            {{ $slot }}
        </td>
    </tr>
</table>
