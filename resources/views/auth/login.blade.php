@extends('layouts.app')

@section('title', 'Sign In — ToolsWallet')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-8 py-10 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
        {{-- Left Photo & Benefits Panel --}}
        <div class="rounded-[1.75rem] bg-[#126f47] dark:bg-[#10231c] text-white p-7 sm:p-10 flex flex-col justify-between gap-8 overflow-hidden relative">
            <div class="space-y-4 relative z-10">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-xs font-semibold text-[#e8f6ed]">
                    <span class="w-2 h-2 rounded-full bg-[#8de8a8]"></span>
                    <span>Unlimited Workspace Access</span>
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl leading-tight">
                    Sign in to unlock unlimited runs and your saved history.
                </h2>
                <p class="text-sm sm:text-base text-[#dff5e7] leading-relaxed">
                    Guests can try tools right away with 5 free daily runs. Sign in for unlimited access across every SEO, image, PDF, YouTube, and calculator utility.
                </p>
            </div>

            <div class="relative z-10 rounded-2xl overflow-hidden border border-white/20 bg-white/10 shadow-lg">
                <img src="{{ asset('images/toolswallet-workspace-hero.png') }}"
                     alt="ToolsWallet online workspace preview"
                     class="w-full h-52 sm:h-60 object-cover">
            </div>

            <ul class="relative z-10 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-[#e8f6ed]">
                <li class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/15 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>Unlimited daily tool runs</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/15 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>Saved SEO audits &amp; scores</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/15 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>Typing &amp; speed history</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/15 flex items-center justify-center shrink-0">&#10003;</span>
                    <span>Personal workspace dashboard</span>
                </li>
            </ul>
        </div>

        {{-- Right Login Form Card --}}
        <div class="studio-card p-7 sm:p-10 flex flex-col justify-center" x-data="{ showPw: false }">
            <div class="mb-6">
                <span class="font-mono text-[11px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">Account Sign In</span>
                <h1 class="font-serif text-3xl sm:text-4xl text-obsidian dark:text-alabaster mt-1">Welcome back</h1>
                <p class="text-sm text-coco-600 dark:text-coco-300 mt-1.5">Sign in to access your saved SEO audits, typing history, and unlimited tools.</p>
            </div>

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="login-email" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Email or admin username</label>
                    <input id="login-email" type="text" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com" class="studio-input">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="login-password" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300">Password</label>
                        <button type="button" @click="showPw = !showPw" class="text-[11px] font-mono text-[#126f47] dark:text-emerald-300 hover:underline" x-text="showPw ? 'Hide' : 'Show'"></button>
                    </div>
                    <input id="login-password" :type="showPw ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="Enter your password" class="studio-input">
                </div>

                <label class="flex items-center gap-2 text-xs text-coco-600 dark:text-coco-300">
                    <input type="checkbox" name="remember" class="rounded border-coco-300 text-[#126f47]">
                    Keep me signed in
                </label>

                <button type="submit" class="studio-btn-primary w-full py-3">Sign In</button>
            </form>

            <div class="mt-6 pt-5 border-t border-coco-200/70 dark:border-obsidian-border flex flex-wrap items-center justify-between gap-2 text-xs text-coco-600 dark:text-coco-300">
                <span>New to ToolsWallet? <a href="{{ route('register') }}" class="underline font-semibold text-[#126f47] dark:text-emerald-300">Create a free account</a></span>
                <a href="{{ route('pages.all_tools') }}" class="hover:underline">Continue as guest &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection
