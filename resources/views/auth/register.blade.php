@extends('layouts.app')

@section('title', 'Create Account — ToolsWallet')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-8 py-10 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
        {{-- Left Photo & Benefits Panel --}}
        <div class="rounded-[1.75rem] bg-[#126f47] dark:bg-[#10231c] text-white p-7 sm:p-10 flex flex-col justify-between gap-8 overflow-hidden relative">
            <div class="space-y-4">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-xs font-semibold text-[#e8f6ed]">
                    <span class="w-2 h-2 rounded-full bg-[#8de8a8]"></span>
                    <span>Free Forever Account</span>
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl leading-tight">
                    Create your free workspace in seconds.
                </h2>
                <p class="text-sm sm:text-base text-[#dff5e7] leading-relaxed">
                    Remove daily guest limits and keep your SEO audits, video jobs, and typing tests organized in one place.
                </p>
            </div>

            <div class="rounded-2xl overflow-hidden border border-white/20 bg-white/10 shadow-lg">
                <img src="{{ asset('images/studio-desktop.jpg') }}"
                     alt="Clean desk workspace with ToolsWallet utilities"
                     class="w-full h-52 sm:h-60 object-cover">
            </div>

            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-[#e8f6ed]">
                <li class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/15 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>No credit card required</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/15 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>Unlimited SEO &amp; image runs</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/15 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>YouTube &amp; PDF workflows</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/15 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>Privacy-first data handling</span>
                </li>
            </ul>
        </div>

        {{-- Right Register Form Card --}}
        <div class="studio-card p-7 sm:p-10 flex flex-col justify-center" x-data="{ showPw: false }">
            <div class="mb-6">
                <span class="font-mono text-[11px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">Get Started Free</span>
                <h1 class="font-serif text-3xl sm:text-4xl text-obsidian dark:text-alabaster mt-1">Create your account</h1>
                <p class="text-sm text-coco-600 dark:text-coco-300 mt-1.5">Save your SEO reports and unlock unlimited access to all utilities.</p>
            </div>

            <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="reg-name" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Full Name</label>
                    <input id="reg-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Alex Morgan" class="studio-input">
                </div>

                <div>
                    <label for="reg-email" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Email</label>
                    <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com" class="studio-input">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="reg-password" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300">Password (8+ chars, mixed case &amp; number)</label>
                        <button type="button" @click="showPw = !showPw" class="text-[11px] font-mono text-[#126f47] dark:text-emerald-300 hover:underline" x-text="showPw ? 'Hide' : 'Show'"></button>
                    </div>
                    <input id="reg-password" :type="showPw ? 'text' : 'password'" name="password" required autocomplete="new-password" placeholder="Create a strong password" class="studio-input">
                </div>

                <div>
                    <label for="reg-password-confirm" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Confirm Password</label>
                    <input id="reg-password-confirm" :type="showPw ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat your password" class="studio-input">
                </div>

                <button type="submit" class="studio-btn-primary w-full py-3">Create Free Account</button>
            </form>

            <div class="mt-6 pt-5 border-t border-coco-200/70 dark:border-obsidian-border flex flex-wrap items-center justify-between gap-2 text-xs text-coco-600 dark:text-coco-300">
                <span>Already have an account? <a href="{{ route('login') }}" class="underline font-semibold text-[#126f47] dark:text-emerald-300">Sign in</a></span>
                <a href="{{ route('pages.all_tools') }}" class="hover:underline">Continue as guest &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection
