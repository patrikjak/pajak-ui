<div {{ $attributes->merge(['class' => 'pajak-email-footer']) }} style="margin: 40px 0 0; font-size: 13px; line-height: 1.6; color: #5D728F;">
    @isset($logo)
        <div class="pajak-email-footer__logo" style="margin: 0 0 12px; font-size: 16px; font-weight: 700; letter-spacing: -0.02em; color: #1A1F2E;">{{ $logo }}</div>
    @endisset

    @isset($links)
        <div class="pajak-email-footer__links" style="margin: 0 0 12px; font-size: 14px;">{{ $links }}</div>
    @endisset

    @if($slot->isNotEmpty())
        <div class="pajak-email-footer__legal">{{ $slot }}</div>
    @endif
</div>
