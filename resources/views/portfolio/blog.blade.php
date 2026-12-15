@extends('layouts.portfolio', ['title' => 'Blog — '.$portfolio['brand']])

@section('content')
    <section class="bg-[#060918] py-20 sm:py-24">
        <div class="mx-auto max-w-5xl px-5 sm:px-8">
            <div class="text-center">
                <span class="inline-flex items-center rounded-md border border-[#7C5CFF]/25 bg-[#7C5CFF]/12 px-3 py-1 text-[0.72rem] font-semibold tracking-[0.14em] text-[#A992FF] uppercase">
                    Writing &amp; Notes
                </span>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                    Thoughts on Web Engineering &amp; UI Craft
                </h1>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-[#9CA3AF]">
                    Articles on frontend architecture, modern dark-mode design systems, and shipping fast web applications.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ($portfolio['blogPosts'] as $post)
                    <article class="project-card flex flex-col justify-between rounded-xl p-6">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="rounded-md bg-[#7C5CFF]/15 px-2.5 py-0.5 font-medium text-[#A992FF]">
                                    {{ $post['tag'] }}
                                </span>
                                <span class="font-mono text-[#6B7280]">{{ $post['readTime'] }}</span>
                            </div>

                            <h2 class="mt-4 text-lg font-bold leading-snug text-white">
                                {{ $post['title'] }}
                            </h2>

                            <p class="mt-2.5 text-sm leading-relaxed text-[#9CA3AF]">
                                {{ $post['excerpt'] }}
                            </p>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-white/[0.06] pt-4 text-xs">
                            <span class="text-[#6B7280]">{{ $post['date'] }}</span>
                            <button type="button"
                                    data-open-modal="contact-modal"
                                    class="cursor-pointer font-semibold text-[#8E73FF] transition hover:text-[#B5A3FF]">
                                Discuss topic &rarr;
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('portfolio.home') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-white/15 bg-[#0D1224] px-5 py-2.5 text-sm font-semibold text-white transition hover:border-[#7C5CFF]/60">
                    <span>&larr; Back to Portfolio</span>
                </a>
            </div>
        </div>
    </section>
@endsection
