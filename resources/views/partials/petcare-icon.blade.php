<svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('grid') <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/> @break
        @case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/> @break
        @case('paw') <circle cx="7" cy="8" r="2.2"/><circle cx="12" cy="5.5" r="2"/><circle cx="17" cy="8" r="2.2"/><path d="M5.5 16.5c.9-2.8 3.4-4.5 6.5-4.5s5.6 1.7 6.5 4.5c.7 2-1.1 3.4-3 2.7-2.4-.9-4.6-.9-7 0-1.9.7-3.7-.7-3-2.7Z"/> @break
        @case('room') <path d="M3 21V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v16M3 10h18M8 10v11m8-11v11M9 6h.01M15 6h.01"/> @break
        @case('search') <circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/> @break
        @case('arrow') <path d="M5 12h14m-6-6 6 6-6 6"/> @break
        @case('plus') <path d="M12 5v14M5 12h14"/> @break
        @case('chevron') <path d="m9 18 6-6-6-6"/> @break
        @case('clock') <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/> @break
        @default <circle cx="12" cy="12" r="9"/>
    @endswitch
</svg>
