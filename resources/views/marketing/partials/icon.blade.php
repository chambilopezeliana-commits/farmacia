@php
    $cls = $class ?? 'h-6 w-6';
    $stroke = 'stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"';
@endphp
<svg viewBox="0 0 24 24" {{ $stroke }} class="{{ $cls }}" aria-hidden="true">
@switch($icon)
    @case('scan')
        <path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M8 8h8v8H8z"/><path d="M12 8v2M12 14v2"/>
    @break
    @case('phone')
        <rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18.5h2"/>
    @break
    @case('bell')
        <path d="M18 8a6 6 0 1 0-12 0c0 7-3 8-3 8h18s-3-1-3-8"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>
    @break
    @case('receipt')
        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1-2-1Z"/><path d="M8 7h8M8 11h8M8 15h5"/>
    @break
    @case('chart')
        <path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M7 14l4-4 3 3 5-6"/><path d="M17 7h4v4"/>
    @break
    @case('boxes')
        <path d="M12 3 4 7v10l8 4 8-4V7l-8-4Z"/><path d="M4 7l8 4 8-4M12 11v10"/>
    @break
    @case('book')
        <path d="M4 19V5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2Zm0 0a2 2 0 0 0 2 2h13"/><path d="M8 7h8"/>
    @break
    @case('whatsapp')
        <path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.6L3 21l1.9-5.6A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8.5 10c.5 3 2.5 5 5.5 5.5l1.5-1.5-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2-1.5 1.5Z"/>
    @break
    @case('chat')
        <path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.6L3 21l1.9-5.6A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8 10h8M8 14h5"/>
    @break
    @case('headset')
        <path d="M3 12a9 9 0 0 1 18 0"/><rect x="3" y="12" width="4" height="6" rx="2"/><rect x="17" y="12" width="4" height="6" rx="2"/><path d="M21 16v-2a9 9 0 0 1-6 8.5M7 20.5V17"/>
    @break
    @case('cart')
        <path d="M3 3h2l2.5 12.5A2 2 0 0 0 9.5 17H18a2 2 0 0 0 2-1.6L21.5 8H6"/><circle cx="10" cy="21" r="1"/><circle cx="18" cy="21" r="1"/>
    @break
    @case('alert')
        <path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
    @break
    @case('layers')
        <path d="m12 2 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 17 9 5 9-5"/>
    @break
    @case('file')
        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>
    @break
    @case('coins')
        <ellipse cx="12" cy="6" rx="8" ry="3"/><path d="M4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6"/><path d="M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>
    @break
    @case('shield')
        <path d="M12 2 4 5v6c0 5 3.5 8.5 8 11 4.5-2.5 8-6 8-11V5l-8-3Z"/><path d="m9 12 2 2 4-4"/>
    @break
    @case('vault')
        <rect x="3" y="3" width="18" height="16" rx="3"/><circle cx="12" cy="11" r="3"/><path d="M12 14v3M17 3l-1.5 2M21 6.5 19 8M3 14l2-1.5M7 3l1.5 2"/>
    @break
    @case('cloud')
        <path d="M17.5 19H6a4 4 0 0 1-.6-8A6 6 0 0 1 17.2 8.6a4.5 4.5 0 0 1 .3 10.4Z"/><path d="M9.5 12 12 9.5 14.5 12M12 9.5V15.5"/>
    @break
    @case('barcode')
        <path d="M4 6v12M8 6v12M12 6v12M16 6v12M20 6v12"/>
    @break
    @case('activity')
        <path d="M22 12h-4l-3 8-6-16-3 8H2"/>
    @break
    @case('return')
        <path d="M9 14 4 9l5-5M4 9h10a6 6 0 0 1 6 6v4"/>
    @break
    @case('transfer')
        <path d="M4 7h13m0 0-3-3m3 3-3 3"/><path d="M20 17H7m0 0 3-3m-3 3 3 3"/>
    @break
    @case('printer')
        <path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="7"/><path d="M6 14.5h12"/>
    @break
    @case('sync')
        <path d="M21 12a9 9 0 0 1-15 6.7L3 15m0 0v5m0-5h5"/><path d="M3 12a9 9 0 0 1 15-6.7L21 9m0 0V4m0 5h-5"/>
    @break
    @case('sparkle')
        <path d="m12 2 1.6 6.4L20 10l-6.4 1.6L12 18l-1.6-6.4L4 10l6.4-1.6L12 2Z"/>
    @break
    @case('check')
        <path d="m4 12 5 5L20 6"/>
    @break
    @case('x')
        <path d="M6 6l12 12M18 6 6 18"/>
    @break
    @case('plus')
        <path d="M12 5v14M5 12h14"/>
    @break
    @case('arrow')
        <path d="M5 12h14M13 6l6 6-6 6"/>
    @break
    @default
        <circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>
@endswitch
</svg>