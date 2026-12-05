@extends('layouts.app')

@section('title', 'Create Account — ToolsWallet')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="studio-card p-8">
        <h1 class="font-serif text-3xl text-obsidian dark:text-alabaster mb-1">Create your account</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mb-6">Save your SEO reports and track typing speed improvements over time.</p>

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="studio-input">
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="studio-input">
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Password (8+ chars, mixed case &amp; number)</label>
                <input type="password" name="password" required class="studio-input">
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="studio-input">
            </div>

            <button type="submit" class="studio-btn-primary w-full">Create Account</button>
        </form>
    </div>
</div>
@endsection
