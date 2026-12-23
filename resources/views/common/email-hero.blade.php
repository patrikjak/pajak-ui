<div {{ $attributes->merge(['class' => 'pajak-email-hero']) }} style="padding: 40px 0 0;">
    @isset($eyebrow)
        <div class="pajak-email-hero__eyebrow" style="margin: 0 0 8px; font-size: 15px; font-weight: 600; line-height: 1.4; color: {{ $color }};">{{ $eyebrow }}</div>
    @endisset

    @isset($title)
        <h1 class="pajak-email-hero__title" style="margin: 0; font-size: 30px; font-weight: 700; line-height: 1.2; letter-spacing: -0.02em; color: #1A1F2E;">{{ $title }}</h1>
    @endisset

    @if($slot->isNotEmpty())
        <div class="pajak-email-hero__sub" style="margin: 12px 0 0; font-size: 17px; line-height: 1.5; color: #45566D;">{{ $slot }}</div>
    @endif
</div>
