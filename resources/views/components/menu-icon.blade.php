@props(['name'])
<svg {{ $attributes->class(['size-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('dashboard')
            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            @break
        @case('clinic')
            <rect x="4" y="3" width="16" height="18" rx="2"/>
            <path d="M10 7h4m-2-2v4M7 12h1m8 0h1m-7 9v-5h4v5"/>
            @break
        @case('doctor')
            <path d="M5 3v5a4 4 0 0 0 8 0V3M4 3h2m6 0h2M9 12v3a5 5 0 0 0 10 0v-2"/>
            <circle cx="19" cy="10" r="3"/>
            @break
        @case('patients')
            <circle cx="9" cy="7" r="3"/>
            <path d="M3 20v-2a6 6 0 0 1 12 0v2m1-16a3 3 0 0 1 0 6m2 4a5 5 0 0 1 3 4v2"/>
            @break
        @case('medicine')
            <path d="m10.5 20.5 10-10a6.36 6.36 0 0 0-9-9l-10 10a6.36 6.36 0 0 0 9 9ZM8.5 8.5l7 7"/>
            @break
        @case('registration')
            <rect x="5" y="4" width="14" height="17" rx="2"/>
            <rect x="9" y="2" width="6" height="4" rx="1"/>
            <path d="M9 13h6m-3-3v6"/>
            @break
        @case('schedule')
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path d="M7 3v4m10-4v4M3 11h18m-14 4h2m6 0h2m-10 3h2"/>
            @break
        @case('examination')
            <rect x="4" y="3" width="16" height="18" rx="2"/>
            <path d="M9 3v3h6V3M7 14h3l2-4 2 7 2-3h1"/>
            @break
        @case('history')
            <path d="M3 11a9 9 0 1 1 2.7 7M3 5v6h6m3-4v5l3 2"/>
            @break
        @case('profile')
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
            @break
        @case('password')
            <rect x="4" y="10" width="16" height="11" rx="3"/>
            <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
            @break
        @case('logout')
            <path d="M9 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4m7-12 4 4-4 4m-8-4h12"/>
            @break
    @endswitch
</svg>
