@extends('layouts.app')

@section('title', 'Contact Us — ToolsWallet')
@section('breadcrumb', 'Contact')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-8 py-10">
    <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Support &amp; Feedback</span>
    <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1 mb-6">Contact ToolsWallet</h1>

    <div class="studio-card p-6 sm:p-8">
        <form method="POST" action="{{ route('pages.contact.submit') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Your Name</label>
                    <input name="name" type="text" required class="studio-input" value="{{ old('name') }}">
                </div>
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Email Address</label>
                    <input name="email" type="email" required class="studio-input" value="{{ old('email') }}">
                </div>
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Subject</label>
                <input name="subject" type="text" required class="studio-input" value="{{ old('subject') }}">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Message</label>
                <textarea name="message" rows="5" required class="studio-input">{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="studio-btn-primary text-xs">Send Message</button>
        </form>
    </div>
</div>
@endsection
