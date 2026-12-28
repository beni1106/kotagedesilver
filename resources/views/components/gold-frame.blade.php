{{-- Bingkai siku emas untuk foto (gaya passepartout museum). --}}
<div {{ $attributes->class(['ks-frame']) }}>
    {{ $slot }}
    <span class="ks-corner -left-3 -top-3 border-l border-t" aria-hidden="true"></span>
    <span class="ks-corner -right-3 -top-3 border-r border-t" aria-hidden="true"></span>
    <span class="ks-corner -bottom-3 -left-3 border-b border-l" aria-hidden="true"></span>
    <span class="ks-corner -bottom-3 -right-3 border-b border-r" aria-hidden="true"></span>
</div>
