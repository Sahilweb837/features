@extends('layouts.app')

@section('title', 'Account Settings — ToolsWallet')
@section('breadcrumb', 'Settings')

@section('content')
<div class="min-h-screen flex flex-col lg:flex-row bg-[#fbfcfb] dark:bg-obsidian">
    <x-dashboard-sidebar />

    <div class="flex-1 min-w-0">
        {{-- Slim Workspace Top Bar --}}
        <div class="px-5 sm:px-8 py-3.5 flex items-center justify-between gap-3 border-b border-coco-200/60 dark:border-obsidian-border bg-white/80 dark:bg-obsidian-soft/80 backdrop-blur-xs">
            <div class="flex items-center gap-2 text-xs text-coco-500">
                <a href="{{ route('dashboard') }}" class="font-semibold text-obsidian dark:text-alabaster hover:text-[#126f47] dark:hover:text-emerald-300 transition">Dashboard</a>
                <span>/</span>
                <span>Settings</span>
            </div>
            <div class="flex items-center gap-2.5">
                <button type="button" @click="$store.theme.toggle()" aria-label="Toggle theme" class="w-8 h-8 rounded-lg border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian flex items-center justify-center text-obsidian dark:text-alabaster">
                    <svg x-show="!$store.theme.dark" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.5 14A8.8 8.8 0 0 1 10 3.5 9 9 0 1 0 20.5 14Z"/></svg>
                    <svg x-show="$store.theme.dark" x-cloak width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                </button>
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian text-xs font-semibold text-obsidian dark:text-alabaster hover:border-[#126f47] transition">Visit Tools &nearr;</a>
            </div>
        </div>

        <div class="w-full max-w-3xl mx-auto px-5 sm:px-8 py-8 space-y-6">
            <div>
                <span class="font-mono text-xs uppercase tracking-widest text-[#126f47] dark:text-emerald-300">Workspace Preferences</span>
                <h1 class="font-serif text-3xl sm:text-4xl text-obsidian dark:text-alabaster mt-1">Account Settings</h1>
                <p class="text-sm text-coco-600 dark:text-coco-300 mt-1">Manage your profile details, password, and appearance preferences.</p>
            </div>

            <form method="POST" action="{{ route('dashboard.settings.update') }}" class="studio-card p-6 sm:p-8 space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="set-name" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Full Name</label>
                        <input id="set-name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="studio-input">
                    </div>
                    <div>
                        <label for="set-email" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Email Address</label>
                        <input id="set-email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="studio-input">
                    </div>
                </div>

                <div class="pt-4 border-t border-coco-200/70 dark:border-obsidian-border space-y-4">
                    <h2 class="text-sm font-semibold text-obsidian dark:text-alabaster">Change Password <span class="font-normal text-xs text-coco-500">(optional)</span></h2>
                    <div>
                        <label for="set-cur-pw" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Current Password</label>
                        <input id="set-cur-pw" type="password" name="current_password" autocomplete="current-password" class="studio-input">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="set-new-pw" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">New Password</label>
                            <input id="set-new-pw" type="password" name="password" autocomplete="new-password" class="studio-input">
                        </div>
                        <div>
                            <label for="set-conf-pw" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Confirm New Password</label>
                            <input id="set-conf-pw" type="password" name="password_confirmation" autocomplete="new-password" class="studio-input">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-coco-200/70 dark:border-obsidian-border flex flex-wrap items-center justify-between gap-3">
                    <div class="text-xs text-coco-500">
                        Role: <strong class="text-obsidian dark:text-alabaster">{{ ucfirst($user->role) }}</strong> &middot; Status: <strong class="text-[#126f47] dark:text-emerald-300">{{ ucfirst($user->status) }}</strong>
                    </div>
                    <button type="submit" class="studio-btn-primary">Save Settings</button>
                </div>
            </form>

            {{-- Appearance Card --}}
            <div class="studio-card p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-obsidian dark:text-alabaster">Appearance Theme</h2>
                    <p class="text-xs text-coco-600 dark:text-coco-300 mt-0.5">Switch between clean Light mode and Obsidian Dark mode.</p>
                </div>
                <button type="button" @click="$store.theme.toggle()" class="studio-btn-secondary text-xs" x-text="$store.theme.dark ? 'Switch to Light Mode' : 'Switch to Dark Mode'"></button>
            </div>
        </div>
    </div>
</div>
@endsection
