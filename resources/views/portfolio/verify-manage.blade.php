@extends('layouts.portfolio', ['title' => 'Verify Gmail — '.$portfolio['brand']])

@section('content')
    <section class="relative flex min-h-[78vh] items-center justify-center overflow-hidden bg-[#060918] py-16">
        <div aria-hidden="true" class="pointer-events-none absolute top-10 left-1/2 h-[340px] w-[340px] -translate-x-1/2 rounded-full bg-[#7C5CFF]/14 blur-[120px]"></div>

        <div class="relative mx-auto w-full max-w-md px-5">
            <div class="rounded-2xl border border-white/[0.09] bg-[#0D1224] p-7 shadow-2xl shadow-black/70 sm:p-8">
                {{-- Header --}}
                <div class="text-center">
                    <div class="stat-icon-box mx-auto flex h-12 w-12 items-center justify-center rounded-xl text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="M22 6l-10 7L2 6"/>
                        </svg>
                    </div>
                    <span class="mt-4 inline-block text-[0.7rem] font-semibold tracking-[0.16em] text-[#8567FF] uppercase">
                        Gmail Verification
                    </span>
                    <h1 class="mt-1.5 text-2xl font-bold text-white">
                        Unlock Portfolio Studio
                    </h1>
                    <p class="mt-2 text-sm text-[#9CA3AF]">
                        Verify your Gmail with a 6-digit code to manage your About Me &amp; Skills.
                    </p>
                </div>

                {{-- Notices & Errors --}}
                @if (session('verify_notice'))
                    <div class="mt-5 rounded-xl border border-[#7C5CFF]/30 bg-[#7C5CFF]/10 px-4 py-3 text-xs text-[#C4B5FD]">
                        {{ session('verify_notice') }}
                    </div>
                @endif

                @if (session('status_success'))
                    <div class="mt-5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs text-emerald-300">
                        {{ session('status_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs text-rose-300">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    $emailValue = old('email', session('verify_email', $adminEmail));
                @endphp

                {{-- Step 1: Request 6-Digit Code --}}
                <form action="{{ route('manage.verify.send') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="verify-gmail" class="mb-1.5 block text-xs font-medium text-slate-300">
                            Admin Gmail Address
                        </label>
                        <input id="verify-gmail"
                               name="email"
                               type="email"
                               required
                               value="{{ $emailValue }}"
                               placeholder="you@gmail.com"
                               class="w-full rounded-lg border border-white/10 bg-[#060918] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-[#7C5CFF] focus:ring-2 focus:ring-[#7C5CFF]/25 focus:outline-none">
                    </div>

                    <button type="submit"
                            class="w-full cursor-pointer rounded-lg border border-[#7C5CFF]/40 bg-[#7C5CFF]/15 px-4 py-2.5 text-sm font-semibold text-[#D6CCFF] transition hover:border-[#7C5CFF] hover:bg-[#7C5CFF]/25 hover:text-white">
                        {{ session('code_sent') ? 'Resend 6-Digit Code to Gmail' : 'Send 6-Digit Code to Gmail' }}
                    </button>
                </form>

                {{-- Step 2: Enter 6-Digit Code --}}
                <form action="{{ route('manage.verify.check') }}" method="POST" class="mt-6 space-y-4 border-t border-white/[0.08] pt-6">
                    @csrf
                    <input type="hidden" name="email" value="{{ $emailValue }}">

                    <div>
                        <label for="verify-code" class="mb-1.5 block text-xs font-medium text-slate-300">
                            6-Digit Verification Code
                        </label>
                        <input id="verify-code"
                               name="code"
                               type="text"
                               inputmode="numeric"
                               pattern="[0-9]{6}"
                               maxlength="6"
                               autocomplete="one-time-code"
                               required
                               placeholder="123456"
                               class="w-full rounded-lg border border-white/10 bg-[#060918] px-4 py-3 text-center font-mono text-xl font-bold tracking-[0.35em] text-white placeholder-slate-600 focus:border-[#7C5CFF] focus:ring-2 focus:ring-[#7C5CFF]/25 focus:outline-none">
                    </div>

                    <button type="submit"
                            class="btn-glow w-full cursor-pointer rounded-lg px-4 py-3 text-sm font-semibold text-white">
                        Verify &amp; Open Studio
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <a href="{{ route('portfolio.home') }}" class="text-xs font-medium text-[#9CA3AF] transition hover:text-white">
                        &larr; Back to Portfolio
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
