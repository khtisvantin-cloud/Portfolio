@extends('layouts.portfolio', ['title' => 'Manage About & Skills — '.$portfolio['brand']])

@section('content')
    <section class="bg-[#060918] py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            {{-- Header --}}
            <div class="flex flex-col justify-between gap-4 border-b border-white/[0.08] pb-8 sm:flex-row sm:items-end">
                <div>
                    <span class="inline-flex items-center rounded-md border border-[#7C5CFF]/25 bg-[#7C5CFF]/12 px-3 py-1 text-[0.7rem] font-semibold tracking-[0.15em] text-[#A992FF] uppercase">
                        Portfolio Studio
                    </span>
                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        Manage About &amp; Skills
                    </h1>
                    <p class="mt-2 text-sm text-[#9CA3AF]">
                        Add, edit, or delete your skills, About Me copy, metrics, and experience timeline. Changes update your live portfolio immediately.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 self-start sm:self-auto">
                    <a href="{{ route('portfolio.home') }}"
                       class="inline-flex items-center gap-2 rounded-lg border border-white/15 bg-[#0D1224] px-4 py-2.5 text-sm font-semibold text-white transition hover:border-[#7C5CFF]/60">
                        <span>&larr; View Live Portfolio</span>
                    </a>

                    <form action="{{ route('manage.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-rose-500/25 bg-rose-500/10 px-4 py-2.5 text-sm font-semibold text-rose-300 transition hover:bg-rose-500/20">
                            <span>Lock Studio</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Flash Success & Validation Alerts --}}
            @if (session('status_success'))
                <div class="mt-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                    {{ session('status_success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ================================================================= --}}
            {{-- 1. SKILLS CRUD MANAGER                                            --}}
            {{-- ================================================================= --}}
            <div id="skills-manager" class="mt-10 rounded-2xl border border-white/[0.08] bg-[#0D1224] p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-[0.7rem] font-semibold tracking-[0.16em] text-[#8567FF] uppercase">
                            Skills CRUD
                        </span>
                        <h2 class="mt-1 text-2xl font-bold text-white">
                            Technologies I Master ({{ $skills->count() }})
                        </h2>
                    </div>
                </div>

                {{-- Create Skill Form --}}
                <form action="{{ route('skills.store') }}" method="POST" class="mt-6 grid grid-cols-1 gap-4 rounded-xl border border-white/[0.07] bg-[#060918]/80 p-4 sm:grid-cols-12 sm:items-end">
                    @csrf
                    <div class="sm:col-span-4">
                        <label for="new-skill-name" class="mb-1.5 block text-xs font-medium text-slate-300">Skill Name</label>
                        <input id="new-skill-name"
                               name="name"
                               type="text"
                               required
                               placeholder="e.g., Laravel"
                               value="{{ old('name') }}"
                               class="w-full rounded-lg border border-white/10 bg-[#0D1224] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-[#7C5CFF] focus:outline-none">
                    </div>

                    <div class="sm:col-span-3">
                        <label for="new-skill-icon" class="mb-1.5 block text-xs font-medium text-slate-300">Icon</label>
                        <select id="new-skill-icon"
                                name="icon_key"
                                class="w-full rounded-lg border border-white/10 bg-[#0D1224] px-3 py-2.5 text-sm text-white focus:border-[#7C5CFF] focus:outline-none">
                            @foreach ($availableIcons as $iconKey)
                                <option value="{{ $iconKey }}" @selected(old('icon_key') === $iconKey)>{{ strtoupper($iconKey) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="new-skill-level" class="mb-1.5 block text-xs font-medium text-slate-300">Level (%)</label>
                        <input id="new-skill-level"
                               name="level"
                               type="number"
                               min="1"
                               max="100"
                               required
                               value="{{ old('level', 85) }}"
                               class="w-full rounded-lg border border-white/10 bg-[#0D1224] px-3 py-2.5 font-mono text-sm text-white focus:border-[#7C5CFF] focus:outline-none">
                    </div>

                    <div class="sm:col-span-1">
                        <label for="new-skill-order" class="mb-1.5 block text-xs font-medium text-slate-300">Order</label>
                        <input id="new-skill-order"
                               name="sort_order"
                               type="number"
                               min="0"
                               max="999"
                               value="{{ old('sort_order', $skills->count() + 1) }}"
                               class="w-full rounded-lg border border-white/10 bg-[#0D1224] px-2.5 py-2.5 font-mono text-sm text-white focus:border-[#7C5CFF] focus:outline-none">
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit"
                                class="btn-glow w-full cursor-pointer rounded-lg px-4 py-2.5 text-sm font-semibold text-white">
                            + Add Skill
                        </button>
                    </div>
                </form>

                {{-- Existing Skills List (Edit + Delete) --}}
                <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @forelse ($skills as $skill)
                        <div class="rounded-xl border border-white/[0.07] bg-[#060918]/75 p-4">
                            <form action="{{ route('skills.update', $skill) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PUT')

                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-white/[0.08] bg-[#0D1224]">
                                        <x-tech-icon :name="$skill->icon_key" size="h-6 w-6" />
                                    </div>
                                    <input name="name"
                                           type="text"
                                           required
                                           value="{{ $skill->name }}"
                                           aria-label="Skill name"
                                           class="min-w-0 flex-1 rounded-lg border border-white/10 bg-[#0D1224] px-2.5 py-1.5 text-sm font-semibold text-white focus:border-[#7C5CFF] focus:outline-none">
                                </div>

                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-[#151C36]">
                                    <div class="skill-bar-fill h-full rounded-full" style="width: {{ $skill->level }}%;"></div>
                                </div>

                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label class="mb-1 block text-[0.65rem] text-slate-400 uppercase">Icon</label>
                                        <select name="icon_key"
                                                class="w-full rounded-md border border-white/10 bg-[#0D1224] px-2 py-1.5 text-xs text-white focus:border-[#7C5CFF] focus:outline-none">
                                            @foreach ($availableIcons as $iconKey)
                                                <option value="{{ $iconKey }}" @selected($skill->icon_key === $iconKey)>{{ strtoupper($iconKey) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[0.65rem] text-slate-400 uppercase">Level %</label>
                                        <input name="level"
                                               type="number"
                                               min="1"
                                               max="100"
                                               required
                                               value="{{ $skill->level }}"
                                               class="w-full rounded-md border border-white/10 bg-[#0D1224] px-2 py-1.5 font-mono text-xs text-white focus:border-[#7C5CFF] focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[0.65rem] text-slate-400 uppercase">Order</label>
                                        <input name="sort_order"
                                               type="number"
                                               min="0"
                                               max="999"
                                               value="{{ $skill->sort_order }}"
                                               class="w-full rounded-md border border-white/10 bg-[#0D1224] px-2 py-1.5 font-mono text-xs text-white focus:border-[#7C5CFF] focus:outline-none">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-1">
                                    <button type="submit"
                                            class="cursor-pointer rounded-lg bg-[#7C5CFF]/20 px-3 py-1.5 text-xs font-semibold text-[#C4B5FD] ring-1 ring-[#7C5CFF]/40 transition hover:bg-[#7C5CFF]/35 hover:text-white">
                                        Save Changes
                                    </button>
                                    <button type="submit"
                                            form="delete-skill-{{ $skill->id }}"
                                            onclick="return confirm('Delete {{ addslashes($skill->name) }}?')"
                                            class="cursor-pointer rounded-lg bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 ring-1 ring-rose-500/25 transition hover:bg-rose-500/25">
                                        Delete
                                    </button>
                                </div>
                            </form>

                            <form id="delete-skill-{{ $skill->id }}" action="{{ route('skills.destroy', $skill) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    @empty
                        <p class="col-span-full py-6 text-center text-sm text-slate-400">
                            No skills yet. Use the form above to add your first skill.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- ================================================================= --}}
            {{-- 2. ABOUT ME & METRICS EDITOR                                      --}}
            {{-- ================================================================= --}}
            <div id="about-manager" class="mt-10 rounded-2xl border border-white/[0.08] bg-[#0D1224] p-6 sm:p-8">
                <span class="text-[0.7rem] font-semibold tracking-[0.16em] text-[#8567FF] uppercase">
                    About Me &amp; Stats
                </span>
                <h2 class="mt-1 text-2xl font-bold text-white">
                    Edit About Section
                </h2>

                @php
                    $aboutHeading = old('heading', $about?->heading ?? $portfolio['aboutHeading']);
                    $aboutSummary = old('summary', $about?->summary ?? $portfolio['aboutSummary']);
                    $extendedLines = old('extended_bio_text', implode("\n", $about?->extended_bio ?? $portfolio['aboutExtended']));
                    $statsList = old('stats', $about?->stats ?? $portfolio['stats']);
                @endphp

                <form action="{{ route('about.update') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="about-heading" class="mb-1.5 block text-xs font-medium text-slate-300">About Heading</label>
                        <input id="about-heading"
                               name="heading"
                               type="text"
                               required
                               value="{{ $aboutHeading }}"
                               class="w-full rounded-lg border border-white/10 bg-[#060918] px-3.5 py-2.5 text-sm text-white focus:border-[#7C5CFF] focus:outline-none">
                    </div>

                    <div>
                        <label for="about-summary" class="mb-1.5 block text-xs font-medium text-slate-300">Short Bio Summary</label>
                        <textarea id="about-summary"
                                  name="summary"
                                  rows="3"
                                  required
                                  class="w-full rounded-lg border border-white/10 bg-[#060918] px-3.5 py-2.5 text-sm text-white focus:border-[#7C5CFF] focus:outline-none">{{ $aboutSummary }}</textarea>
                    </div>

                    <div>
                        <label for="about-extended" class="mb-1.5 block text-xs font-medium text-slate-300">Extended Bio Paragraphs (one paragraph per line)</label>
                        <textarea id="about-extended"
                                  name="extended_bio_text"
                                  rows="4"
                                  class="w-full rounded-lg border border-white/10 bg-[#060918] px-3.5 py-2.5 text-sm text-white focus:border-[#7C5CFF] focus:outline-none">{{ $extendedLines }}</textarea>
                    </div>

                    <div>
                        <h3 class="mb-3 text-xs font-semibold tracking-wider text-slate-300 uppercase">4 Portfolio Metrics</h3>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach ($statsList as $idx => $stat)
                                <div class="grid grid-cols-12 gap-2.5 rounded-xl border border-white/[0.07] bg-[#060918]/80 p-3.5">
                                    <div class="col-span-4">
                                        <label class="mb-1 block text-[0.65rem] text-slate-400 uppercase">Value</label>
                                        <input name="stats[{{ $idx }}][value]"
                                               type="text"
                                               required
                                               value="{{ $stat['value'] }}"
                                               class="w-full rounded-md border border-white/10 bg-[#0D1224] px-2.5 py-1.5 font-mono text-sm font-bold text-white focus:border-[#7C5CFF] focus:outline-none">
                                    </div>
                                    <div class="col-span-5">
                                        <label class="mb-1 block text-[0.65rem] text-slate-400 uppercase">Label</label>
                                        <input name="stats[{{ $idx }}][label]"
                                               type="text"
                                               required
                                               value="{{ $stat['label'] }}"
                                               class="w-full rounded-md border border-white/10 bg-[#0D1224] px-2.5 py-1.5 text-sm text-white focus:border-[#7C5CFF] focus:outline-none">
                                    </div>
                                    <div class="col-span-3">
                                        <label class="mb-1 block text-[0.65rem] text-slate-400 uppercase">Icon</label>
                                        <select name="stats[{{ $idx }}][icon]"
                                                class="w-full rounded-md border border-white/10 bg-[#0D1224] px-2 py-1.5 text-xs text-white focus:border-[#7C5CFF] focus:outline-none">
                                            @foreach (['calendar', 'code', 'smile', 'trophy'] as $statIcon)
                                                <option value="{{ $statIcon }}" @selected(($stat['icon'] ?? 'code') === $statIcon)>{{ ucfirst($statIcon) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="btn-glow cursor-pointer rounded-lg px-6 py-2.5 text-sm font-semibold text-white">
                            Save About Section
                        </button>
                    </div>
                </form>
            </div>

            {{-- ================================================================= --}}
            {{-- 3. EXPERIENCE TIMELINE CRUD                                       --}}
            {{-- ================================================================= --}}
            <div id="experience-manager" class="mt-10 rounded-2xl border border-white/[0.08] bg-[#0D1224] p-6 sm:p-8">
                <span class="text-[0.7rem] font-semibold tracking-[0.16em] text-[#8567FF] uppercase">
                    Experience CRUD
                </span>
                <h2 class="mt-1 text-2xl font-bold text-white">
                    Career &amp; Experience ({{ $experiences->count() }})
                </h2>

                {{-- Add Experience Form --}}
                <form action="{{ route('experiences.store') }}" method="POST" class="mt-6 space-y-4 rounded-xl border border-white/[0.07] bg-[#060918]/80 p-4">
                    @csrf
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-slate-300">Period</label>
                            <input name="period"
                                   type="text"
                                   required
                                   placeholder="2024 — Present"
                                   class="w-full rounded-lg border border-white/10 bg-[#0D1224] px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-[#7C5CFF] focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-slate-300">Role</label>
                            <input name="role"
                                   type="text"
                                   required
                                   placeholder="Full-Stack Developer"
                                   class="w-full rounded-lg border border-white/10 bg-[#0D1224] px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-[#7C5CFF] focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-slate-300">Company</label>
                            <input name="company"
                                   type="text"
                                   required
                                   placeholder="CodeCraft Studio"
                                   class="w-full rounded-lg border border-white/10 bg-[#0D1224] px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-[#7C5CFF] focus:outline-none">
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                        <div class="flex-1">
                            <label class="mb-1.5 block text-xs font-medium text-slate-300">Summary</label>
                            <input name="summary"
                                   type="text"
                                   required
                                   placeholder="Short description of key responsibilities and achievements..."
                                   class="w-full rounded-lg border border-white/10 bg-[#0D1224] px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-[#7C5CFF] focus:outline-none">
                        </div>
                        <button type="submit"
                                class="btn-glow cursor-pointer rounded-lg px-5 py-2 text-sm font-semibold text-white">
                            + Add Experience
                        </button>
                    </div>
                </form>

                {{-- Existing Experiences --}}
                <div class="mt-6 space-y-4">
                    @foreach ($experiences as $exp)
                        <div class="rounded-xl border border-white/[0.07] bg-[#060918]/75 p-4">
                            <form action="{{ route('experiences.update', $exp) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                    <input name="period"
                                           type="text"
                                           required
                                           value="{{ $exp->period }}"
                                           class="rounded-lg border border-white/10 bg-[#0D1224] px-3 py-1.5 font-mono text-xs text-[#C4B5FD] focus:border-[#7C5CFF] focus:outline-none">
                                    <input name="role"
                                           type="text"
                                           required
                                           value="{{ $exp->role }}"
                                           class="rounded-lg border border-white/10 bg-[#0D1224] px-3 py-1.5 text-sm font-semibold text-white focus:border-[#7C5CFF] focus:outline-none">
                                    <input name="company"
                                           type="text"
                                           required
                                           value="{{ $exp->company }}"
                                           class="rounded-lg border border-white/10 bg-[#0D1224] px-3 py-1.5 text-sm text-slate-300 focus:border-[#7C5CFF] focus:outline-none">
                                </div>
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                    <input name="summary"
                                           type="text"
                                           required
                                           value="{{ $exp->summary }}"
                                           class="flex-1 rounded-lg border border-white/10 bg-[#0D1224] px-3 py-1.5 text-sm text-[#9CA3AF] focus:border-[#7C5CFF] focus:outline-none">
                                    <div class="flex items-center gap-2">
                                        <button type="submit"
                                                class="cursor-pointer rounded-lg bg-[#7C5CFF]/20 px-3 py-1.5 text-xs font-semibold text-[#C4B5FD] ring-1 ring-[#7C5CFF]/40 transition hover:bg-[#7C5CFF]/35 hover:text-white">
                                            Save
                                        </button>
                                        <button type="submit"
                                                form="delete-exp-{{ $exp->id }}"
                                                onclick="return confirm('Delete this experience entry?')"
                                                class="cursor-pointer rounded-lg bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 ring-1 ring-rose-500/25 transition hover:bg-rose-500/25">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <form id="delete-exp-{{ $exp->id }}" action="{{ route('experiences.destroy', $exp) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
