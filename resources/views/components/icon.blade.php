@props(['name'])
<svg {{ $attributes->merge(['class' => 'h-4 w-4 shrink-0', 'viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true']) }}>
    @switch($name)
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('edit')
            <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />
            @break
        @case('trash')
            <path d="M4 7h16M10 11v6M14 11v6M5 7l1 13h12l1-13M9 7V4h6v3" />
            @break
        @case('eye')
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
            <circle cx="12" cy="12" r="3" />
            @break
        @case('upload')
            <path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v4h16v-4" />
            @break
        @case('check')
            <path d="m5 12 4 4L19 6" />
            @break
        @case('x')
            <path d="m6 6 12 12M18 6 6 18" />
            @break
        @case('home')
            <path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-9Z" />
            <path d="M9 21v-7h6v7" />
            @break
        @case('database')
            <ellipse cx="12" cy="5" rx="8" ry="3" />
            <path d="M4 5v7c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12v7c0 1.7 3.6 3 8 3s8-1.3 8-3v-7" />
            @break
        @case('students')
            <path d="M16 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20" />
            <circle cx="9.5" cy="7" r="3.5" />
            <path d="M21 20v-1.5a4 4 0 0 0-3-3.87M16 4.13a3.5 3.5 0 0 1 0 6.74" />
            @break
        @case('teachers')
            <path d="M16 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20" />
            <circle cx="9.5" cy="7" r="3.5" />
            <path d="m15 12 2 2 4-4" />
            @break
        @case('subjects')
            <path d="M12 6.5C10.5 5.2 8.4 4.5 5 4.5V19c3.4 0 5.5.7 7 2 1.5-1.3 3.6-2 7-2V4.5c-3.4 0-5.5.7-7 2Z" />
            <path d="M12 6.5V21" />
            @break
        @case('classes')
            <path d="M6 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M2 21h20" />
            <path d="M10 7h4M10 11h4M10 15h4" />
            @break
        @case('exams')
            <path d="M9 4h6v3H9V4Z" />
            <path d="M8 5H6a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
            <path d="M9 12h6M9 16h6" />
            @break
        @case('sessions')
            <rect x="3" y="5" width="18" height="16" rx="2" />
            <path d="M16 3v4M8 3v4M3 10h18M12 14v3l2 1.5" />
            @break
        @case('recap')
            <path d="M4 20V10M10 20V4M16 20v-7M22 20H2" />
            @break
        @case('settings')
            <circle cx="12" cy="12" r="3" />
            <path d="M4 6h2M8 6h12M4 12h11M17 12h3M4 18h8M14 18h6M8 4v4M17 10v4M13 16v4" />
            @break
        @case('proctor')
            <path d="M12 3 4.5 6v5c0 4.6 3 8.4 7.5 10 4.5-1.6 7.5-5.4 7.5-10V6L12 3Z" />
            <path d="m9 12 2 2 4-4" />
            @break
        @case('file-check')
            <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z" />
            <path d="M14 3v5h5M9 14l2 2 4-4" />
            @break
        @case('draft')
            <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z" />
            <path d="M14 3v5h5M9 12h6M9 16h4" />
            @break
        @case('play')
            <path d="M8 5.5v13l11-6.5-11-6.5Z" />
            @break
        @case('lock')
            <rect x="5" y="10" width="14" height="11" rx="2" />
            <path d="M8 10V7a4 4 0 1 1 8 0v3" />
            @break
        @case('user')
            <circle cx="12" cy="8" r="3.5" />
            <path d="M5 20c.6-3.4 3-5.25 7-5.25s6.4 1.85 7 5.25" />
            @break
        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break
        @case('logout')
            <path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4" />
            <path d="M14 16l4-4-4-4M18 12H9" />
            @break
        @case('printer')
            <path d="M7 8V3h10v5" />
            <path d="M7 17H5a2 2 0 0 1-2-2v-4a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v4a2 2 0 0 1-2 2h-2" />
            <path d="M7 14h10v7H7z" />
            @break
    @endswitch
</svg>
