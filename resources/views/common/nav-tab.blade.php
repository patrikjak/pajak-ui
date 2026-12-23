@if($href !== null)
    <a {{ $attributes->merge(['class' => 'pajak-tabbar__tab', 'href' => $href])->class(['is-active' => $active]) }} @if($active) aria-current="page" @endif>
        @include('pajak::common.partials.nav-tab-body')
    </a>
@else
    <div {{ $attributes->merge(['class' => 'pajak-tabbar__tab'])->class(['is-active' => $active]) }} role="tab" tabindex="{{ $active ? '0' : '-1' }}" @if($active) aria-selected="true" @else aria-selected="false" @endif>
        @include('pajak::common.partials.nav-tab-body')
    </div>
@endif
