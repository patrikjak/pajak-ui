@use('Pajak\Ui\Common\Enums\AlertType')

@php
    [$alertBackground, $alertTitleColor] = match($type) {
        AlertType::Info => ['#EBF0FB', '#1E4A9E'],
        AlertType::Success => ['#E8F7EF', '#176B3B'],
        AlertType::Warning => ['#FFF8E8', '#8A5410'],
        AlertType::Error => ['#FDEEED', '#A01C1A'],
    };
@endphp

<table {{ $attributes->merge(['class' => 'pajak-email-alert'])->class(["pajak-email-alert--$type->value"]) }} role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%; margin: 24px 0; background: {{ $alertBackground }}; border-radius: 12px; border-collapse: separate;">
    <tr>
        <td class="pajak-email-alert__body" style="padding: 16px 24px; font-size: 15px; line-height: 1.5; color: #1A1F2E;">
            @isset($title)
                <div class="pajak-email-alert__title" style="margin: 0 0 2px; font-weight: 600; color: {{ $alertTitleColor }};">{{ $title }}</div>
            @endisset
            <div class="pajak-email-alert__message">{{ $slot }}</div>
        </td>
    </tr>
</table>
