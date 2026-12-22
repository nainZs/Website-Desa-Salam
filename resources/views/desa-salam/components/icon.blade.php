<svg class="icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($icon)
        @case('phone')
            <rect x="5.5" y="2" width="13" height="20" rx="2.7"/><path d="M10 5h4M11 19h2"/>
            @break
        @case('arrow')
            <path d="M4 12h16m-7-7 7 7-7 7"/>
            @break
        @case('down')
            <path d="M12 4v16m-6-6 6 6 6-6"/>
            @break
        @case('download')
            <path d="M12 3v12m-5-5 5 5 5-5M4 15v4a2 2 0 002 2h12a2 2 0 002-2v-4"/>
            @break
        @case('tiles')
            <rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><path d="M17.5 14v7M14 17.5h7"/>
            @break
        @case('check')
            <path d="M8 4H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2M8 14l3 3 5-6"/><rect x="8" y="2" width="8" height="4" rx="1"/>
            @break
        @case('store')
            <path d="M4 10v11h16V10M3 3h18l1 6c0 4-5 4-5 0-1 4-5 4-5 0-1 4-5 4-5 0-1 4-5 4-5 0zM9 21v-7h6v7"/>
            @break
        @case('photo')
            <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="16" cy="8" r="2"/><path d="m3 18 6-7 6 7 3-3 3 3"/>
            @break
        @case('news')
            <path d="M5 21h13a3 3 0 003-3V3H6v15a2 2 0 01-4 0V7h4M10 7h7M10 11h7M10 15h4"/>
            @break
        @case('notice')
            <path d="M4 8h5l11-5v16L9 14H4a2 2 0 01-2-2v-2a2 2 0 012-2ZM9 8v6M5 14l1 7h4l-1-7"/>
            @break
        @case('chat')
            <path d="M20 3H4a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h3v4l6-4h7a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Z"/><path d="M7 9h10M7 13h6"/>
            @break
        @case('search')
            <circle cx="10" cy="10" r="6"/><path d="m15 15 6 6"/>
            @break
        @case('star')
            <path d="m12 2 3 6.4 7 1-5 4.9 1.2 7L12 18l-6.2 3.3 1.2-7-5-4.9 7-1Z"/>
            @break
        @case('dashboard')
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
            @break
        @case('home')
            <path d="m3 10 9-7 9 7v11H3zM9 21v-8h6v8"/>
            @break
        @case('office')
            <path d="m2 8 10-5 10 5H2M3 21h18M5 10v9m5-9v9m5-9v9m5-9v9"/>
            @break
        @case('leaf')
            <path d="M20 3C7 2 2 9 6 16c8 5 15-1 14-13ZM4 21 16 9"/>
            @break
        @case('document')
            <path d="M14 3H5v18h14V8zM14 3v5h5M8 12h8M8 16h6"/>
            @break
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4m8-4v4"/>
            @break
        @case('users')
            <circle cx="9" cy="8" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3m2-16a3 3 0 0 1 0 6m1 3a5 5 0 0 1 3 5v2"/>
            @break
        @case('settings')
            <path d="m9 3-1 3-3 1-2 4 2 2v4l4 2 3-1 3 1 4-3v-3l2-3-3-3h-3l-2-4z"/><circle cx="12" cy="12" r="3"/>
            @break
        @case('eye')
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>
            @break
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16"/>
            @break
        @case('close')
            <path d="m6 6 12 12M6 18 18 6"/>
            @break
        @case('call')
            <path d="M21 16.5v3a2 2 0 0 1-2.2 2A18 18 0 0 1 2.5 5.2A2 2 0 0 1 4.5 3h3a1.5 1.5 0 0 1 1.5 1.3l.6 3a1.5 1.5 0 0 1-.5 1.5L7.8 10a14 14 0 0 0 6.2 6.2l1.2-1.3a1.5 1.5 0 0 1 1.5-.5l3 .6a1.5 1.5 0 0 1 1.3 1.5Z"/>
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
            @break
        @case('pin')
            <path d="M12 22s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/>
            @break
        @case('plus')
            <path d="M12 4v16M4 12h16"/>
            @break
    @endswitch
</svg>
