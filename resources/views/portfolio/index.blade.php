@extends('layouts.portfolio')

@section('content')
    {{-- ===================================================================== --}}
    {{-- 2. HERO SECTION (2-Column Split)                                      --}}
    {{-- ===================================================================== --}}
    <section id="home" class="relative overflow-hidden bg-[#060918] pt-12 pb-16 sm:pt-16 sm:pb-20 lg:pt-20 lg:pb-24">
        {{-- Ambient Background Glow --}}
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 right-0 h-[440px] w-[440px] rounded-full bg-[#7C5CFF]/12 blur-[120px]"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-0 -left-24 h-[320px] w-[320px] rounded-full bg-[#4F46E5]/10 blur-[110px]"></div>

        <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-12 lg:gap-8">
            {{-- Left Column --}}
            <div class="lg:col-span-6">
                <span class="inline-flex items-center rounded-md border border-[#7C5CFF]/25 bg-[#7C5CFF]/12 px-3 py-1.5 text-[0.72rem] font-semibold tracking-[0.14em] text-[#A992FF] uppercase">
                    {{ $portfolio['badge'] }}
                </span>

                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-[3.45rem] lg:leading-[1.12]">
                    Hi, I'm <span class="text-[#8567FF]">{{ $portfolio['name'] }}</span>
                    <span class="mt-2 block text-[2.05rem] font-bold tracking-tight text-white sm:text-[2.45rem] lg:text-[2.65rem]">
                        {{ $portfolio['headlineSuffix'] }}
                    </span>
                </h1>

                <p class="mt-5 max-w-lg text-[0.98rem] leading-relaxed text-[#9CA3AF]">
                    {{ $portfolio['bio'] }}
                </p>

                {{-- CTA Button Row --}}
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="#projects"
                       class="btn-glow inline-flex items-center gap-2 rounded-lg px-6 py-3 text-sm font-semibold text-white">
                        <span>View My Work</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="7" y1="17" x2="17" y2="7"/>
                            <polyline points="7 7 17 7 17 17"/>
                        </svg>
                    </a>

                    <a href="{{ route('portfolio.cv') }}"
                       class="inline-flex items-center gap-2 rounded-lg border border-white/15 bg-[#0D1224]/70 px-6 py-3 text-sm font-semibold text-white transition duration-200 hover:border-[#7C5CFF]/60 hover:bg-[#131A35]">
                        <span>Download CV</span>
                        <svg class="h-4 w-4 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                    </a>
                </div>

                {{-- Tech Stack Row --}}
                <div class="mt-10">
                    <p class="text-[0.72rem] font-semibold tracking-[0.14em] text-[#9CA3AF] uppercase">
                        Technologies I Work With
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-4 sm:gap-5">
                        @foreach ($portfolio['heroTech'] as $tech)
                            <div class="group relative flex h-10 w-10 items-center justify-center rounded-lg border border-white/[0.06] bg-[#0D1224]/80 transition duration-200 hover:-translate-y-1 hover:border-[#7C5CFF]/45 hover:bg-[#131A35]"
                                 title="{{ $tech['name'] }}">
                                <x-tech-icon :name="$tech['key']" size="h-6 w-6" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right Column: Portrait, Glowing Circle, Dot Grid, Curved Arrow & Glassmorphism Code Card --}}
            <div class="relative mx-auto flex w-full max-w-[500px] items-center justify-center lg:col-span-6 lg:max-w-none">
                {{-- Top-Right Dot Grid Pattern --}}
                <div aria-hidden="true" class="hero-dot-grid pointer-events-none absolute top-2 right-4 h-24 w-24 opacity-60 sm:right-8"></div>

                {{-- Glowing Purple Circle + Portrait & Code Card Below Profile --}}
                <div class="relative flex w-full max-w-[420px] flex-col items-center justify-center py-4">
                    <div class="relative flex items-center justify-center">
                        {{-- Hand-Drawn Curved Arrow pointing toward Portrait --}}
                        <svg aria-hidden="true"
                             class="pointer-events-none absolute bottom-4 -left-14 z-20 hidden h-20 w-20 text-slate-300/65 sm:block"
                             viewBox="0 0 90 90"
                             fill="none">
                            <path d="M46 76 C22 72, 16 54, 30 48 C40 44, 42 56, 30 58 C16 60, 12 36, 38 18"
                                  stroke="currentColor"
                                  stroke-width="1.6"
                                  stroke-linecap="round"/>
                            <path d="M29 16 L40 16 L38 27"
                                  stroke="currentColor"
                                  stroke-width="1.6"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>

                        {{-- Ambient Electric Purple Halo --}}
                        <div aria-hidden="true" class="hero-orb pointer-events-none absolute top-1/2 left-1/2 h-[300px] w-[300px] -translate-x-1/2 -translate-y-1/2 rounded-full opacity-90 blur-[2px] sm:h-[355px] sm:w-[355px]"></div>

                        {{-- Circular Backlit Portrait Frame --}}
                        <div class="relative z-10 h-[290px] w-[290px] overflow-hidden rounded-full bg-gradient-to-tr from-[#5B3DF5] via-[#8B6EFF] to-[#C4B5FD] p-[3px] shadow-[0_0_70px_rgba(124,92,255,0.45)] sm:h-[345px] sm:w-[345px]">
                            <div class="relative h-full w-full overflow-hidden rounded-full bg-[#060918]">
                                <img src="{{ asset('images/vantin-portrait.jpg') }}?v=2"
                                     alt="{{ $portfolio['name'] }} — {{ $portfolio['role'] }}"
                                     class="h-full w-full object-cover object-top">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-full bg-gradient-to-tr from-[#7C5CFF]/25 via-transparent to-[#A78BFA]/15"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Glassmorphism Code Card Positioned Below Profile --}}
                    <div class="glass-code-card animate-float-slow relative z-20 mt-6 w-full max-w-[290px] rounded-xl p-4 sm:max-w-[310px]">
                        <div class="mb-3 flex items-center justify-between border-b border-white/[0.08] pb-2">
                            <span class="font-mono text-[0.7rem] font-medium text-slate-400">&lt;/&gt; Code</span>
                            <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.85)]"></span>
                        </div>
                        <pre class="overflow-x-auto font-mono text-[0.72rem] leading-[1.6] text-slate-300"><code><span class="text-[#A78BFA]">const</span> <span class="text-[#60A5FA]">developer</span> <span class="text-slate-400">=</span> <span class="text-slate-300">{</span>
  <span class="text-[#C4B5FD]">name</span>: <span class="text-[#F59E0B]">"{{ $portfolio['codeCard']['name'] }}"</span>,
  <span class="text-[#C4B5FD]">skills</span>: [<span class="text-[#F59E0B]">"HTML"</span>, <span class="text-[#F59E0B]">"CSS"</span>,
    <span class="text-[#F59E0B]">"JavaScript"</span>, <span class="text-[#F59E0B]">"React"</span>],
  <span class="text-[#C4B5FD]">passion</span>: <span class="text-[#F59E0B]">"Building things
    for the web"</span>
<span class="text-slate-300">};</span></code></pre>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 3. ABOUT ME & METRICS SECTION (2-Column Split)                        --}}
    {{-- ===================================================================== --}}
    <section id="about" class="border-y border-white/[0.05] bg-[#0A0F24] py-20 sm:py-24">
        <div class="mx-auto grid max-w-6xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-12 lg:gap-14">
            {{-- Left Column --}}
            <div class="lg:col-span-5">
                <span class="inline-flex items-center rounded-md border border-[#7C5CFF]/25 bg-[#7C5CFF]/12 px-3 py-1 text-[0.7rem] font-semibold tracking-[0.14em] text-[#A992FF] uppercase">
                    About Me
                </span>

                <h2 class="mt-4 text-3xl font-bold tracking-tight text-white sm:text-[2rem] sm:leading-[1.22]">
                    {{ $portfolio['aboutHeading'] }}
                </h2>

                <p class="mt-4 text-[0.94rem] leading-relaxed text-[#9CA3AF]">
                    {{ $portfolio['aboutSummary'] }}
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <button type="button"
                            data-open-modal="about-modal"
                            class="inline-flex cursor-pointer items-center gap-2.5 rounded-lg border border-white/15 bg-[#0D1224] px-5 py-2.5 text-sm font-medium text-white transition duration-200 hover:border-[#7C5CFF]/60 hover:bg-[#131A35]">
                        <span>Learn More About Me</span>
                        <svg class="h-4 w-4 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </button>

                    <a href="{{ route('portfolio.manage') }}#about-manager"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-[#7C5CFF]/25 bg-[#7C5CFF]/10 px-4 py-2.5 text-xs font-semibold text-[#B9A7FF] transition duration-200 hover:border-[#7C5CFF]/60 hover:bg-[#7C5CFF]/20 hover:text-white">
                        <span>Edit About</span>
                    </a>
                </div>
            </div>

            {{-- Right Column: 2x2 Hairline-Divided Metrics Grid --}}
            <div class="lg:col-span-7">
                <div class="grid grid-cols-1 sm:grid-cols-2">
                    @foreach ($portfolio['stats'] as $index => $stat)
                        @php
                            $borderClasses = match ($index) {
                                0 => 'border-b border-white/[0.08] sm:border-r',
                                1 => 'border-b border-white/[0.08]',
                                2 => 'border-b border-white/[0.08] sm:border-r sm:border-b-0',
                                default => '',
                            };
                        @endphp
                        <div class="flex items-center gap-4 px-5 py-7 sm:px-8 sm:py-8 {{ $borderClasses }}">
                            <div class="stat-icon-box flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-white">
                                <x-stat-icon :name="$stat['icon']" size="h-5 w-5" />
                            </div>
                            <div>
                                <div class="text-2xl font-bold tracking-tight text-white sm:text-[1.75rem]">
                                    {{ $stat['value'] }}
                                </div>
                                <div class="mt-0.5 text-xs font-medium text-[#9CA3AF] sm:text-sm">
                                    {{ $stat['label'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 4. SKILLS SECTION (3-Column Grid of 9 Skills)                         --}}
    {{-- ===================================================================== --}}
    <section id="skills" class="bg-[#060918] py-20 sm:py-24">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <div class="text-center">
                <span class="text-[0.72rem] font-semibold tracking-[0.18em] text-[#8567FF] uppercase">
                    My Skills
                </span>
                <h2 class="mt-2.5 text-3xl font-bold tracking-tight text-white sm:text-[2.1rem]">
                    Technologies I Master
                </h2>
                <div class="mt-4">
                    <a href="{{ route('portfolio.manage') }}#skills-manager"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-[#7C5CFF]/25 bg-[#7C5CFF]/10 px-3.5 py-1.5 text-xs font-semibold text-[#B9A7FF] transition duration-200 hover:border-[#7C5CFF]/60 hover:bg-[#7C5CFF]/20 hover:text-white">
                        <span>Manage Skills</span>
                    </a>
                </div>
            </div>

            <div id="skills-grid" class="mt-14 grid grid-cols-1 gap-x-10 gap-y-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($portfolio['skills'] as $skill)
                    <div class="group flex items-center gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-white/[0.06] bg-[#0D1224] transition duration-200 group-hover:border-[#7C5CFF]/40">
                            <x-tech-icon :name="$skill['key']" size="h-6 w-6" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="mb-2 flex items-center justify-between text-sm">
                                <span class="font-semibold text-white">{{ $skill['name'] }}</span>
                                <span class="font-mono text-xs font-medium text-[#9CA3AF]">{{ $skill['level'] }}%</span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-[#151C36]">
                                <div class="skill-bar-fill h-full rounded-full"
                                     data-skill-bar
                                     data-target-width="{{ $skill['level'] }}%"
                                     style="width: {{ $skill['level'] }}%;"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 5. FEATURED PROJECTS SECTION (3-Column Showcase + Carousel Dots)      --}}
    {{-- ===================================================================== --}}
    <section id="projects" class="border-y border-white/[0.05] bg-[#0A0F24] py-20 sm:py-24">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <div class="text-center">
                <span class="text-[0.72rem] font-semibold tracking-[0.18em] text-[#8567FF] uppercase">
                    Featured Projects
                </span>
                <h2 class="mt-2.5 text-3xl font-bold tracking-tight text-white sm:text-[2.1rem]">
                    Some of My Recent Work
                </h2>
                <div class="mx-auto mt-3.5 h-[3px] w-12 rounded-full bg-gradient-to-r from-[#7C5CFF] to-[#A78BFA]"></div>
            </div>

            @php
                $projectSlides = array_chunk($portfolio['projects'], 3);
            @endphp

            <div class="mt-12" data-project-carousel>
                @foreach ($projectSlides as $slideIndex => $slideProjects)
                    <div data-carousel-slide="{{ $slideIndex }}"
                         class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3 {{ $slideIndex === 0 ? '' : 'hidden' }}">
                        @foreach ($slideProjects as $project)
                            <article class="project-card group flex flex-col overflow-hidden rounded-xl">
                                {{-- Top Mockup Thumbnail with Subtle Number Overlay --}}
                                <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#060918]">
                                    <img src="{{ asset($project['image']) }}"
                                         alt="{{ $project['title'] }}"
                                         loading="lazy"
                                         class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0D1224]/70 via-transparent to-transparent"></div>
                                    <span class="absolute top-3 left-3.5 rounded-md px-2 py-0.5 font-mono text-xs font-semibold backdrop-blur-md {{ $project['theme'] === 'light' ? 'bg-[#060918]/75 text-white' : 'bg-[#060918]/60 text-slate-200' }}">
                                        {{ $project['number'] }}
                                    </span>
                                </div>

                                {{-- Card Content --}}
                                <div class="flex flex-1 flex-col p-5">
                                    <h3 class="text-lg font-bold text-white transition group-hover:text-[#A992FF]">
                                        {{ $project['title'] }}
                                    </h3>
                                    <p class="mt-1.5 text-sm leading-relaxed text-[#9CA3AF]">
                                        {{ $project['shortDescription'] }}
                                    </p>

                                    <div class="mt-6 flex items-center justify-end pt-1">
                                        <button type="button"
                                                data-project-trigger
                                                data-project='@json($project)'
                                                class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-semibold text-[#8E73FF] transition hover:text-[#B5A3FF]">
                                            <span>View Project</span>
                                            <span aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endforeach

                {{-- Carousel Pagination Dots --}}
                <div class="mt-9 flex items-center justify-center gap-2.5" role="tablist" aria-label="Featured project slides">
                    @foreach ($projectSlides as $slideIndex => $slideProjects)
                        <button type="button"
                                role="tab"
                                aria-selected="{{ $slideIndex === 0 ? 'true' : 'false' }}"
                                aria-label="Show project page {{ $slideIndex + 1 }}"
                                data-carousel-dot="{{ $slideIndex }}"
                                class="h-2.5 cursor-pointer rounded-full transition-all duration-300 {{ $slideIndex === 0 ? 'w-6 bg-[#7C5CFF] shadow-[0_0_12px_rgba(124,92,255,0.8)]' : 'w-2.5 bg-white/20 hover:bg-white/40' }}">
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 6. FOOTER & CONTACT SECTION (3-Column Layout + Bottom Bar)            --}}
    {{-- ===================================================================== --}}
    <footer id="contact" class="bg-[#060918] pt-20 pb-10">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-8">
                {{-- Left Column: Contact CTA --}}
                <div class="lg:col-span-4">
                    <span class="text-[0.7rem] font-semibold tracking-[0.16em] text-[#8567FF] uppercase">
                        Let's Work Together
                    </span>
                    <h2 class="mt-2.5 text-2xl font-bold tracking-tight text-white sm:text-[1.7rem]">
                        Have a project in mind?
                    </h2>
                    <p class="mt-3 max-w-xs text-sm leading-relaxed text-[#9CA3AF]">
                        I'm always open to discussing new projects and opportunities. Let's create something amazing together!
                    </p>
                    <div class="mt-6">
                        <button type="button"
                                data-open-modal="contact-modal"
                                class="btn-glow inline-flex cursor-pointer items-center gap-2 rounded-lg px-5 py-2.5 text-sm font-semibold text-white">
                            <span>Get In Touch</span>
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="7" y1="17" x2="17" y2="7"/>
                                <polyline points="7 7 17 7 17 17"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Center Column: Bordered Dark Testimonial Card --}}
                <div class="lg:col-span-5">
                    <div class="rounded-xl border border-white/[0.08] bg-[#0D1224] p-6 shadow-xl shadow-black/30">
                        <div class="flex items-start gap-3.5">
                            <span aria-hidden="true" class="shrink-0 font-serif text-5xl leading-none text-[#7C5CFF]">
                                &ldquo;
                            </span>
                            <p class="text-sm leading-relaxed text-slate-300">
                                {{ $portfolio['testimonial']['quote'] }}
                            </p>
                        </div>

                        <div class="mt-5 flex items-center gap-3.5 pl-1">
                            <img src="{{ asset($portfolio['testimonial']['avatar']) }}"
                                 alt="{{ $portfolio['testimonial']['author'] }}"
                                 loading="lazy"
                                 class="h-10 w-10 rounded-full object-cover ring-2 ring-[#7C5CFF]/40">
                            <div>
                                <div class="text-sm font-semibold text-white">
                                    {{ $portfolio['testimonial']['author'] }}
                                </div>
                                <div class="text-xs text-[#9CA3AF]">
                                    {{ $portfolio['testimonial']['role'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Follow Me & Direct Contact --}}
                <div class="lg:col-span-3 lg:pl-4">
                    <span class="text-[0.7rem] font-semibold tracking-[0.16em] text-[#8567FF] uppercase">
                        Follow Me
                    </span>

                    <div class="mt-4 flex items-center gap-3.5">
                        @foreach ($portfolio['socials'] as $social)
                            @php
                                $socialColor = match ($social['key']) {
                                    'github' => 'text-white hover:text-[#A992FF]',
                                    'linkedin' => 'text-[#38BDF8] hover:text-[#7DD3FC]',
                                    'twitter' => 'text-[#38BDF8] hover:text-[#7DD3FC]',
                                    'instagram' => 'text-[#EC4899] hover:text-[#F472B6]',
                                    default => 'text-white',
                                };
                            @endphp
                            <a href="{{ $social['url'] }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="{{ $social['name'] }}"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/[0.08] bg-[#0D1224] transition duration-200 hover:-translate-y-0.5 hover:border-[#7C5CFF]/50 {{ $socialColor }}">
                                <x-social-icon :name="$social['key']" size="h-4.5 w-4.5" />
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-6 space-y-3 text-sm">
                        <a href="mailto:{{ $portfolio['contact']['email'] }}"
                           class="flex items-center gap-2.5 text-slate-300 transition hover:text-white">
                            <svg class="h-4 w-4 shrink-0 text-[#8567FF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="M22 6l-10 7L2 6"/>
                            </svg>
                            <span>{{ $portfolio['contact']['email'] }}</span>
                        </a>

                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $portfolio['contact']['phone']) }}"
                           class="flex items-center gap-2.5 text-slate-300 transition hover:text-white">
                            <svg class="h-4 w-4 shrink-0 text-[#8567FF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0122 16.92z"/>
                            </svg>
                            <span>{{ $portfolio['contact']['phone'] }}</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="mt-14 flex flex-col items-center justify-between gap-3 border-t border-white/[0.07] pt-6 text-xs text-[#6B7280] sm:flex-row">
                <p>&copy; {{ now()->year }} {{ $portfolio['fullName'] }}. All rights reserved.</p>
                <p>
                    Made with <span class="text-rose-500" aria-label="love">&hearts;</span> by <span class="font-medium text-slate-300">{{ $portfolio['name'] }}</span>
                </p>
            </div>
        </div>
    </footer>

    {{-- ===================================================================== --}}
    {{-- ABOUT ME DETAILS MODAL                                                --}}
    {{-- ===================================================================== --}}
    <div id="about-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="about-modal-title"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-[#03050F]/80 p-4 backdrop-blur-md">
        <div class="relative max-h-[88vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-white/10 bg-[#0D1224] p-6 shadow-2xl sm:p-8">
            <button type="button"
                    data-close-modal="about-modal"
                    aria-label="Close about dialog"
                    class="absolute top-4 right-4 inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-white/10 text-[#9CA3AF] transition hover:border-white/25 hover:text-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>

            <span class="text-[0.7rem] font-semibold tracking-[0.16em] text-[#8567FF] uppercase">
                About {{ $portfolio['name'] }}
            </span>
            <h3 id="about-modal-title" class="mt-1.5 text-2xl font-bold text-white">
                Background &amp; Experience
            </h3>

            <div class="mt-4 space-y-3 text-sm leading-relaxed text-[#9CA3AF]">
                @foreach ($portfolio['aboutExtended'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="mt-6 space-y-4 border-t border-white/[0.08] pt-6">
                @foreach ($portfolio['experience'] as $item)
                    <div class="rounded-xl border border-white/[0.06] bg-[#060918]/70 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h4 class="font-semibold text-white">{{ $item['role'] }}</h4>
                            <span class="font-mono text-xs text-[#A992FF]">{{ $item['period'] }}</span>
                        </div>
                        <div class="mt-0.5 text-xs font-medium text-slate-400">{{ $item['company'] }}</div>
                        <p class="mt-2 text-sm text-[#9CA3AF]">{{ $item['summary'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- PROJECT DETAIL MODAL                                                  --}}
    {{-- ===================================================================== --}}
    <div id="project-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="project-modal-title"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-[#03050F]/80 p-4 backdrop-blur-md">
        <div class="relative max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-white/10 bg-[#0D1224] shadow-2xl">
            <button type="button"
                    data-close-modal="project-modal"
                    aria-label="Close project details"
                    class="absolute top-4 right-4 z-10 inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-white/15 bg-[#060918]/80 text-slate-200 backdrop-blur-sm transition hover:border-white/35 hover:text-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>

            <div class="aspect-[16/9] w-full overflow-hidden bg-[#060918]">
                <img id="project-modal-image" src="" alt="" class="h-full w-full object-cover">
            </div>

            <div class="p-6 sm:p-7">
                <div class="flex items-center gap-3">
                    <span id="project-modal-number" class="rounded-md bg-[#7C5CFF]/15 px-2.5 py-0.5 font-mono text-xs font-semibold text-[#A992FF]"></span>
                    <span id="project-modal-category" class="text-xs font-medium tracking-wider text-slate-400 uppercase"></span>
                </div>

                <h3 id="project-modal-title" class="mt-2.5 text-2xl font-bold text-white"></h3>
                <p id="project-modal-description" class="mt-2.5 text-sm leading-relaxed text-[#9CA3AF]"></p>

                <div class="mt-5">
                    <h4 class="text-xs font-semibold tracking-wider text-slate-300 uppercase">Key Highlights</h4>
                    <ul id="project-modal-highlights" class="mt-2.5 space-y-2 text-sm text-[#9CA3AF]"></ul>
                </div>

                <div class="mt-5">
                    <h4 class="text-xs font-semibold tracking-wider text-slate-300 uppercase">Tech Stack</h4>
                    <div id="project-modal-stack" class="mt-2.5 flex flex-wrap gap-2"></div>
                </div>

                <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-white/[0.08] pt-5">
                    <a id="project-modal-live"
                       href="#"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-glow inline-flex items-center gap-1.5 rounded-lg px-5 py-2.5 text-sm font-semibold text-white">
                        <span>Live Preview</span>
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"/>
                            <polyline points="7 7 17 7 17 17"/>
                        </svg>
                    </a>
                    <a id="project-modal-repo"
                       href="#"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-[#060918] px-5 py-2.5 text-sm font-semibold text-white transition hover:border-[#7C5CFF]/60">
                        <span>Source Code</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
