<table {{ $attributes->merge(['class' => 'pajak-email-wrap']) }} role="presentation" align="center" width="600" cellpadding="0" cellspacing="0" border="0" style="width: 100%; max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 16px; border-collapse: separate;">
    <tr>
        <td class="pajak-email-wrap__inner" style="padding: 40px; font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 1.6; color: #1A1F2E; text-align: left; -webkit-font-smoothing: antialiased;">
            {{ $slot }}
        </td>
    </tr>
</table>
