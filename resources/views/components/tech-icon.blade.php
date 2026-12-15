@props(['name', 'size' => 'w-7 h-7'])

@switch($name)
    @case('html')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M5.9 27.2L3.5 2h25l-2.4 25.2L16 30l-10.1-2.8z" fill="#E44D26"/>
            <path d="M16 27.9l8.1-2.3 2-21.6H16v23.9z" fill="#F16529"/>
            <path d="M16 13.5h-4.1l-.3-3.2H16V7.2H8.2l.1.8.8 8.7H16v-3.2zm0 8.2l-3.5-.9-.2-2.5H9.2l.4 4.9 6.4 1.8v-3.3z" fill="#EBEBEB"/>
            <path d="M16 13.5v3.2h3.8l-.4 4-3.4.9v3.3l6.4-1.8.8-8.8.1-.8H16zm0-6.3v3.1h7.5l.1-.8.2-1.5.1-.8H16z" fill="#FFFFFF"/>
        </svg>
        @break

    @case('css')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M5.9 27.2L3.5 2h25l-2.4 25.2L16 30l-10.1-2.8z" fill="#1572B6"/>
            <path d="M16 27.9l8.1-2.3 2-21.6H16v23.9z" fill="#33A9DC"/>
            <path d="M16 13.5h4.1l.3-3.2H16V7.2h7.8l-.1.8-.8 8.7H16v-3.2z" fill="#FFFFFF"/>
            <path d="M16 21.7l-3.5-.9-.2-2.5H9.2l.4 4.9 6.4 1.8v-3.3z" fill="#EBEBEB"/>
            <path d="M19.8 16.6l-.4 4.2-3.4.9v3.3l6.4-1.8.7-7.4h-3.3v.8z" fill="#FFFFFF"/>
            <path d="M16 7.2v3.1H8.5l-.1-.8-.2-1.5-.1-.8H16zm0 6.3v3.2h-3.5l-.1-.8-.2-1.6-.1-.8H16z" fill="#EBEBEB"/>
        </svg>
        @break

    @case('javascript')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect x="3" y="3" width="26" height="26" rx="3" fill="#F7DF1E"/>
            <path d="M18.6 22.9c.5.9 1.2 1.6 2.5 1.6 1 0 1.7-.5 1.7-1.2 0-.9-.7-1.2-1.8-1.7l-.6-.3c-1.8-.8-3-1.7-3-3.8 0-1.9 1.4-3.3 3.7-3.3 1.6 0 2.7.6 3.6 2l-2 1.3c-.4-.8-.9-1.1-1.6-1.1-.7 0-1.2.5-1.2 1.1 0 .8.5 1.1 1.6 1.6l.6.3c2.1.9 3.3 1.8 3.3 3.9 0 2.2-1.8 3.5-4.1 3.5-2.3 0-3.8-1.1-4.5-2.5l1.8-1.4zm-8.8.2c.4.7.8 1.3 1.7 1.3.8 0 1.4-.3 1.4-1.6v-8.4h2.6v8.5c0 2.6-1.5 3.8-3.7 3.8-2 0-3.2-1-3.8-2.3l1.8-1.3z" fill="#0A0E1F"/>
        </svg>
        @break

    @case('typescript')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect x="3" y="3" width="26" height="26" rx="3" fill="#3178C6"/>
            <path d="M11.6 15.6H8v-2.1h9.7v2.1h-3.6v9.9h-2.5v-9.9zm6.7 8.1c.7.6 1.8 1.1 3 1.1 1.3 0 2.1-.6 2.1-1.5 0-.8-.5-1.2-1.9-1.7l-.8-.3c-1.9-.7-3-1.7-3-3.4 0-2 1.6-3.4 4.1-3.4 1.5 0 2.7.4 3.5 1l-1 1.9c-.6-.4-1.5-.8-2.4-.8-1.1 0-1.7.5-1.7 1.2 0 .7.6 1.1 1.8 1.5l.8.3c2.2.8 3.3 1.8 3.3 3.6 0 2.2-1.7 3.7-4.5 3.7-1.7 0-3.2-.5-4.1-1.2l.8-2z" fill="#FFFFFF"/>
        </svg>
        @break

    @case('react')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <circle cx="16" cy="16" r="2.6" fill="#61DAFB"/>
            <ellipse cx="16" cy="16" rx="12.5" ry="4.9" stroke="#61DAFB" stroke-width="1.6"/>
            <ellipse cx="16" cy="16" rx="12.5" ry="4.9" transform="rotate(60 16 16)" stroke="#61DAFB" stroke-width="1.6"/>
            <ellipse cx="16" cy="16" rx="12.5" ry="4.9" transform="rotate(120 16 16)" stroke="#61DAFB" stroke-width="1.6"/>
        </svg>
        @break

    @case('nextjs')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <circle cx="16" cy="16" r="13" fill="#0B0F1F" stroke="rgba(255,255,255,0.22)" stroke-width="1.2"/>
            <path d="M11.2 22V10.5h2.1l7.9 11.4c-.6.5-1.3.9-2.1 1.2l-5.8-8.6V22h-2.1zm8.4-11.5h2v7.6l-2-2.9v-4.7z" fill="#FFFFFF"/>
        </svg>
        @break

    @case('nodejs')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M16 3L27.3 9.5v13L16 29 4.7 22.5v-13L16 3z" fill="#539E43" fill-opacity="0.16" stroke="#68A063" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M12.2 20.5v-9h1.9l4.2 6v-6h1.7v9h-1.8l-4.3-6.1v6.1h-1.7z" fill="#83CD29"/>
        </svg>
        @break

    @case('tailwind')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M16 8.5c-3.6 0-5.85 1.8-6.75 5.4 1.35-1.8 2.92-2.47 4.72-2.02 1.03.26 1.77 1 2.58 1.82 1.33 1.35 2.86 2.9 6.2 2.9 3.6 0 5.85-1.8 6.75-5.4-1.35 1.8-2.92 2.47-4.72 2.02-1.03-.26-1.77-1-2.58-1.82C20.87 10.05 19.34 8.5 16 8.5zM9.25 16.6c-3.6 0-5.85 1.8-6.75 5.4 1.35-1.8 2.92-2.47 4.72-2.02 1.03.26 1.77 1 2.58 1.82 1.33 1.35 2.86 2.9 6.2 2.9 3.6 0 5.85-1.8 6.75-5.4-1.35 1.8-2.92 2.47-4.72 2.02-1.03-.26-1.77-1-2.58-1.82-1.33-1.35-2.86-2.9-6.2-2.9z" fill="#38BDF8"/>
        </svg>
        @break

    @case('git')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M28.4 14.8L17.2 3.6a1.7 1.7 0 00-2.4 0L12.5 5.9l2.9 2.9a2 2 0 012.6 2.6l2.8 2.8a2 2 0 11-1.2 1.2L17 12.8v7a2 2 0 11-1.7-.1v-7.1a2 2 0 01-1.1-2.6L11.3 7.1 3.6 14.8a1.7 1.7 0 000 2.4l11.2 11.2a1.7 1.7 0 002.4 0l11.2-11.2a1.7 1.7 0 000-2.4z" fill="#F05032"/>
        </svg>
        @break

    @case('laravel')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M5 7l6 3.4v10.2l5 2.8 5-2.8V14l6-3.4v7.4l-6 3.4v4.2L16 28.5 5 22.2V7z" stroke="#FF2D20" stroke-width="1.9" stroke-linejoin="round"/>
            <path d="M5 7l6-3.2L17 7l-6 3.4L5 7zm16 3.6l6-3.2v6.6l-6 3.4v-6.8z" stroke="#FF2D20" stroke-width="1.6" stroke-linejoin="round"/>
        </svg>
        @break

    @case('php')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <ellipse cx="16" cy="16" rx="13" ry="8.5" fill="#777BB4" fill-opacity="0.22" stroke="#8993BE" stroke-width="1.6"/>
            <text x="16" y="19.5" text-anchor="middle" fill="#C7D2FE" font-size="9" font-weight="700" font-family="monospace">PHP</text>
        </svg>
        @break

    @case('vue')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M3 6h5.5L16 19 23.5 6H29L16 28 3 6z" fill="#41B883"/>
            <path d="M8.5 6h4.2L16 11.8 19.3 6h4.2L16 19 8.5 6z" fill="#35495E"/>
        </svg>
        @break

    @case('python')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M15.8 4c-5 0-4.7 2.2-4.7 2.2v2.3h4.8v.7H9.2S6 8.8 6 14s2.8 5 2.8 5h1.7v-2.4s-.1-2.8 2.8-2.8h4.7s2.7 0 2.7-2.6V6.7S21.1 4 15.8 4zm-2.6 1.6a.9.9 0 110 1.8.9.9 0 010-1.8z" fill="#3776AB"/>
            <path d="M16.2 28c5 0 4.7-2.2 4.7-2.2v-2.3h-4.8v-.7h6.7S26 23.2 26 18s-2.8-5-2.8-5h-1.7v2.4s.1 2.8-2.8 2.8H14s-2.7 0-2.7 2.6v4.5S10.9 28 16.2 28zm2.6-1.6a.9.9 0 110-1.8.9.9 0 010 1.8z" fill="#FFD43B"/>
        </svg>
        @break

    @case('mysql')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <ellipse cx="16" cy="8.5" rx="9.5" ry="4" stroke="#38BDF8" stroke-width="1.8"/>
            <path d="M6.5 8.5v15c0 2.2 4.25 4 9.5 4s9.5-1.8 9.5-4v-15" stroke="#38BDF8" stroke-width="1.8"/>
            <path d="M6.5 16c0 2.2 4.25 4 9.5 4s9.5-1.8 9.5-4" stroke="#F59E0B" stroke-width="1.6"/>
        </svg>
        @break

    @case('docker')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect x="7" y="13" width="3.5" height="3.2" rx="0.5" fill="#2496ED"/>
            <rect x="11.5" y="13" width="3.5" height="3.2" rx="0.5" fill="#2496ED"/>
            <rect x="16" y="13" width="3.5" height="3.2" rx="0.5" fill="#2496ED"/>
            <rect x="11.5" y="9" width="3.5" height="3.2" rx="0.5" fill="#2496ED"/>
            <rect x="16" y="9" width="3.5" height="3.2" rx="0.5" fill="#2496ED"/>
            <path d="M4.5 17.5h19.5c1.5 0 2.7-.8 3.3-1.9.8.6 1.2 1.6 1.2 2.6 0 4.2-4.6 7.3-11.7 7.3-7.6 0-12.3-3.2-12.3-8z" fill="#2496ED" fill-opacity="0.85"/>
        </svg>
        @break

    @case('figma')
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M12.5 4H16v8h-3.5a4 4 0 110-8z" fill="#F24E1E"/>
            <path d="M16 4h3.5a4 4 0 110 8H16V4z" fill="#FF7262"/>
            <path d="M12.5 12H16v8h-3.5a4 4 0 110-8z" fill="#A259FF"/>
            <circle cx="19.5" cy="16" r="4" fill="#1ABCFE"/>
            <path d="M12.5 20H16v4a4 4 0 11-3.5-4z" fill="#0ACF83"/>
        </svg>
        @break

    @default
        <svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 24 24" fill="none" stroke="#A78BFA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="8 7 3 12 8 17"/>
            <polyline points="16 7 21 12 16 17"/>
            <line x1="14" y1="4" x2="10" y2="20"/>
        </svg>
@endswitch
