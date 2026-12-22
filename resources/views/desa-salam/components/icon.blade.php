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
    @endswitch
</svg>
