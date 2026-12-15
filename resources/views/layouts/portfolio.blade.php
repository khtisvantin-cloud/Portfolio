<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $portfolio['bio'] }}">

    <title>{{ $title ?? $portfolio['brand'].' — '.$portfolio['name'].' | '.$portfolio['role'] }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="alternate icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#060918] text-[#9CA3AF] antialiased selection:bg-[#7C5CFF]/35 selection:text-white">
    {{-- Sticky Navigation Bar --}}
    <header id="site-header" class="sticky top-0 z-40 w-full border-b border-white/[0.07] bg-[#060918]/85 backdrop-blur-xl transition-colors duration-300">
        <div class="mx-auto flex h-[74px] max-w-6xl items-center justify-between px-5 sm:px-8">
            {{-- Brand Logo --}}
            <a href="{{ route('portfolio.home') }}" class="group inline-flex items-center gap-2.5 text-white focus:outline-none">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#7C5CFF]/12 text-[#8C6EFF] ring-1 ring-[#7C5CFF]/25 transition-all duration-200 group-hover:bg-[#7C5CFF]/20 group-hover:ring-[#7C5CFF]/50">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="8 7 3 12 8 17"/>
                        <polyline points="16 7 21 12 16 17"/>
                        <line x1="14" y1="4" x2="10" y2="20"/>
                    </svg>
                </span>
                <span class="text-[1.1rem] font-bold tracking-tight text-white">{{ $portfolio['brand'] }}</span>
            </a>

            {{-- Desktop Center Links --}}
            @php
                $isHome = ($activeNav ?? 'home') === 'home';
            @endphp
            <nav aria-label="Primary" class="hidden items-center gap-7 md:flex">
                <a href="{{ $isHome ? '#home' : route('portfolio.home') }}"
                   data-nav-section="home"
                   class="nav-link text-[0.9rem] font-medium {{ $isHome ? 'is-active text-white' : 'text-[#9CA3AF] hover:text-white' }}">
                    Home
                </a>
                <a href="{{ $isHome ? '#about' : route('portfolio.home').'#about' }}"
                   data-nav-section="about"
                   class="nav-link text-[0.9rem] font-medium text-[#9CA3AF] hover:text-white">
                    About
                </a>
                <a href="{{ $isHome ? '#skills' : route('portfolio.home').'#skills' }}"
                   data-nav-section="skills"
                   class="nav-link text-[0.9rem] font-medium text-[#9CA3AF] hover:text-white">
                    Skills
                </a>
                <a href="{{ $isHome ? '#projects' : route('portfolio.home').'#projects' }}"
                   data-nav-section="projects"
                   class="nav-link text-[0.9rem] font-medium text-[#9CA3AF] hover:text-white">
                    Projects
                </a>
                <a href="{{ route('portfolio.blog') }}"
                   class="nav-link text-[0.9rem] font-medium {{ ($activeNav ?? '') === 'blog' ? 'is-active text-white' : 'text-[#9CA3AF] hover:text-white' }}">
                    Blog
                </a>
                <a href="{{ $isHome ? '#contact' : route('portfolio.home').'#contact' }}"
                   data-nav-section="contact"
                   class="nav-link text-[0.9rem] font-medium text-[#9CA3AF] hover:text-white">
                    Contact
                </a>
            </nav>

            {{-- Right CTA + Mobile Menu Trigger --}}
            <div class="flex items-center gap-3">
                <button type="button"
                        data-open-modal="contact-modal"
                        class="btn-glow inline-flex cursor-pointer items-center gap-1.5 rounded-lg px-4 py-2 text-[0.875rem] font-semibold text-white">
                    <span>Hire Me</span>
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="7" y1="17" x2="17" y2="7"/>
                        <polyline points="7 7 17 7 17 17"/>
                    </svg>
                </button>

                <button type="button"
                        id="mobile-menu-toggle"
                        aria-label="Toggle navigation menu"
                        aria-expanded="false"
                        class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-lg border border-white/10 bg-[#0D1224] text-white transition hover:border-[#7C5CFF]/50 md:hidden">
                    <svg id="mobile-menu-icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="4" y1="7" x2="20" y2="7"/>
                        <line x1="4" y1="12" x2="20" y2="12"/>
                        <line x1="4" y1="17" x2="20" y2="17"/>
                    </svg>
                    <svg id="mobile-menu-icon-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-menu" class="hidden border-t border-white/[0.07] bg-[#0A0F24]/95 px-5 py-4 backdrop-blur-xl md:hidden">
            <nav aria-label="Mobile" class="flex flex-col gap-1">
                <a href="{{ $isHome ? '#home' : route('portfolio.home') }}" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-white hover:bg-white/5">Home</a>
                <a href="{{ $isHome ? '#about' : route('portfolio.home').'#about' }}" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-[#9CA3AF] hover:bg-white/5 hover:text-white">About</a>
                <a href="{{ $isHome ? '#skills' : route('portfolio.home').'#skills' }}" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-[#9CA3AF] hover:bg-white/5 hover:text-white">Skills</a>
                <a href="{{ $isHome ? '#projects' : route('portfolio.home').'#projects' }}" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-[#9CA3AF] hover:bg-white/5 hover:text-white">Projects</a>
                <a href="{{ route('portfolio.blog') }}" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-[#9CA3AF] hover:bg-white/5 hover:text-white">Blog</a>
                <a href="{{ $isHome ? '#contact' : route('portfolio.home').'#contact' }}" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-[#9CA3AF] hover:bg-white/5 hover:text-white">Contact</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Contact / Hire Me Modal --}}
    <div id="contact-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="contact-modal-title"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-[#03050F]/80 p-4 backdrop-blur-md">
        <div class="relative w-full max-w-lg rounded-2xl border border-white/10 bg-[#0D1224] p-6 shadow-2xl shadow-black/80 sm:p-7">
            <button type="button"
                    data-close-modal="contact-modal"
                    aria-label="Close contact dialog"
                    class="absolute top-4 right-4 inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-white/10 text-[#9CA3AF] transition hover:border-white/25 hover:text-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>

            <span class="inline-block text-[0.7rem] font-semibold tracking-[0.16em] text-[#8C6EFF] uppercase">
                Let's Work Together
            </span>
            <h3 id="contact-modal-title" class="mt-1.5 text-2xl font-bold text-white">
                Start a conversation
            </h3>
            <p class="mt-1.5 text-sm text-[#9CA3AF]">
                Tell me about your project timeline and goals. I typically respond within 24 hours.
            </p>

            <form id="contact-form" action="{{ route('portfolio.contact') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="contact-name" class="mb-1.5 block text-xs font-medium text-slate-300">Your Name</label>
                        <input id="contact-name"
                               name="name"
                               type="text"
                               required
                               placeholder="Sarah Johnson"
                               class="w-full rounded-lg border border-white/10 bg-[#060918] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-[#7C5CFF] focus:ring-2 focus:ring-[#7C5CFF]/25 focus:outline-none">
                    </div>
                    <div>
                        <label for="contact-email" class="mb-1.5 block text-xs font-medium text-slate-300">Email Address</label>
                        <input id="contact-email"
                               name="email"
                               type="email"
                               required
                               placeholder="sarah@techstart.io"
                               class="w-full rounded-lg border border-white/10 bg-[#060918] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-[#7C5CFF] focus:ring-2 focus:ring-[#7C5CFF]/25 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="contact-subject" class="mb-1.5 block text-xs font-medium text-slate-300">Project Type</label>
                    <input id="contact-subject"
                           name="subject"
                           type="text"
                           placeholder="Web Application / Redesign / Consulting"
                           class="w-full rounded-lg border border-white/10 bg-[#060918] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-[#7C5CFF] focus:ring-2 focus:ring-[#7C5CFF]/25 focus:outline-none">
                </div>

                <div>
                    <label for="contact-message" class="mb-1.5 block text-xs font-medium text-slate-300">Project Details</label>
                    <textarea id="contact-message"
                              name="message"
                              rows="4"
                              required
                              placeholder="Share a brief overview of what you'd like to build..."
                              class="w-full rounded-lg border border-white/10 bg-[#060918] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 transition focus:border-[#7C5CFF] focus:ring-2 focus:ring-[#7C5CFF]/25 focus:outline-none"></textarea>
                </div>

                <div id="contact-feedback" class="hidden rounded-lg px-3.5 py-2.5 text-sm"></div>

                <div class="flex items-center justify-end gap-3 pt-1">
                    <button type="button"
                            data-close-modal="contact-modal"
                            class="cursor-pointer rounded-lg border border-white/12 px-4 py-2.5 text-sm font-medium text-slate-300 transition hover:border-white/25 hover:text-white">
                        Cancel
                    </button>
                    <button type="submit"
                            id="contact-submit-btn"
                            class="btn-glow inline-flex cursor-pointer items-center gap-2 rounded-lg px-5 py-2.5 text-sm font-semibold text-white">
                        <span>Send Message</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"/>
                            <polyline points="7 7 17 7 17 17"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if (session('contact_success'))
        <div class="fixed right-5 bottom-5 z-50 rounded-xl border border-emerald-500/30 bg-[#0D1224] px-4 py-3 text-sm text-emerald-300 shadow-2xl">
            {{ session('contact_success') }}
        </div>
    @endif
</body>
</html>
