@extends('layouts.app')

@section('title', 'Sign In — ToolsWallet')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="studio-card p-8">
        <h1 class="font-serif text-3xl text-obsidian dark:text-alabaster mb-1">Welcome back</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mb-6">Sign in to access your saved SEO audits and typing history.</p>

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label for="login-email" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Email or admin username</label>
                <input id="login-email" type="text" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="studio-input">
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Password</label>
                <input type="password" name="password" required class="studio-input">
            </div>

            <label class="flex items-center gap-2 text-xs text-coco-600 dark:text-coco-300">
                <input type="checkbox" name="remember" class="rounded border-coco-300 text-coco-600">
                Keep me signed in
            </label>

            <button type="submit" class="studio-btn-primary w-full">Sign In</button>
        </form>

        <p class="mt-6 text-xs text-center text-coco-500 dark:text-coco-300">
            New to ToolsWallet? <a href="{{ route('register') }}" class="underline font-semibold text-obsidian dark:text-coco-200">Create an account</a>
        </p>
    </div>
</div>
@endsection
