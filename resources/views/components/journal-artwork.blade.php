@props(['slug' => null])

<svg {{ $attributes->merge([
    'class' => 'journal-artwork',
    'viewBox' => '0 0 200 200',
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => '1.4',
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'aria-hidden' => 'true',
    'focusable' => 'false',
]) }}>
    @switch($slug)
        @case('desain-yang-tenang')
            <circle cx="100" cy="100" r="54" />
            <circle cx="100" cy="100" r="35" opacity=".7" />
            <circle cx="100" cy="100" r="17" opacity=".45" />
            <path d="M34 136h132" opacity=".6" />
            <circle cx="100" cy="100" r="2.6" fill="currentColor" stroke="none" />
            @break

        @case('menulis-lebih-banyak')
            <path d="M44 54v98" opacity=".35" />
            <path d="M40 62h8M40 82h8M40 102h8M40 122h8M40 142h8" opacity=".5" />
            <path d="M60 62h96M60 82h96M60 102h68M60 122h88M60 142h52" />
            @break

        @case('pertanyaan-yang-tepat')
            <circle cx="100" cy="100" r="56" stroke-dasharray="3 7" opacity=".4" />
            <path d="M74 72l20 24M126 72l-20 24M100 115v24M82 146h36" opacity=".7" />
            <circle cx="68" cy="68" r="8" />
            <circle cx="132" cy="68" r="8" />
            <circle cx="100" cy="104" r="11" />
            <circle cx="74" cy="146" r="6" />
            <circle cx="126" cy="146" r="6" />
            @break

        @case('figma-ke-produksi')
            <rect x="46" y="46" width="78" height="78" rx="6" />
            <rect x="76" y="76" width="78" height="78" rx="6" opacity=".65" />
            <path d="M46 124L124 46" opacity=".35" />
            <circle cx="76" cy="76" r="3.2" fill="currentColor" stroke="none" />
            <circle cx="124" cy="46" r="2.4" fill="currentColor" stroke="none" />
            <path d="M138 138h16M146 130v16" opacity=".6" />
            @break

        @case('aplikasi-custom-vs-software-siap-pakai')
            <rect x="38" y="52" width="54" height="96" rx="6" />
            <rect x="108" y="52" width="54" height="96" rx="6" stroke-dasharray="5 6" opacity=".8" />
            <path d="M50 72h30M50 88h22M50 104h28M50 122h30" opacity=".8" />
            <circle cx="135" cy="94" r="15" opacity=".8" />
            <path d="M135 86v16M127 94h16" opacity=".8" />
            @break

        @case('sistem-inventory-multi-gudang')
            <rect x="38" y="52" width="48" height="40" rx="4" />
            <rect x="38" y="108" width="48" height="40" rx="4" />
            <rect x="114" y="52" width="48" height="40" rx="4" />
            <rect x="114" y="108" width="48" height="40" rx="4" />
            <path d="M92 72h14M100 64l8 8-8 8" opacity=".7" />
            <path d="M108 128h-14M100 120l-8 8 8 8" opacity=".7" />
            @break

        @default
            <circle cx="100" cy="100" r="52" opacity=".8" />
            <path d="M100 48v104M48 100h104" opacity=".25" />
    @endswitch
</svg>
