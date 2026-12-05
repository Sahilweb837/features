@extends('layouts.app')

@section('title', 'Base64 & URL Encoder — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="base64Studio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Utility Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Base64 &amp; URL Encoder</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">UTF-8 safe Base64 and URL encoding/decoding for API payloads, tokens, and query strings.</p>
    </div>

    <div class="studio-card p-6 space-y-5">
        <div class="flex flex-wrap gap-2">
            <button type="button" @click="mode = 'base64'" :class="mode === 'base64' ? 'studio-btn-primary' : 'studio-btn-secondary'" class="text-xs">Base64 Mode</button>
            <button type="button" @click="mode = 'url'" :class="mode === 'url' ? 'studio-btn-primary' : 'studio-btn-secondary'" class="text-xs">URL Mode</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Plain Text</label>
                <textarea x-model="plain" @input="encode()" rows="8" class="studio-input font-mono text-xs" placeholder="Enter text to encode..."></textarea>
            </div>
            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label class="text-xs font-mono uppercase text-coco-500">Encoded Output</label>
                    <button type="button" @click="copy()" class="text-xs font-mono text-coco-600 dark:text-coco-300 hover:underline" x-text="copied ? 'Copied!' : 'Copy'"></button>
                </div>
                <textarea x-model="encoded" @input="decode()" rows="8" class="studio-input font-mono text-xs" placeholder="Or paste encoded string to decode..."></textarea>
            </div>
        </div>
        <p x-show="error" x-text="error" class="text-xs text-terracotta font-mono"></p>
    </div>
</div>

@push('scripts')
<script>
function base64Studio() {
    return {
        mode: 'base64',
        plain: 'ToolsWallet Studio 2026',
        encoded: 'VG9vbHNXYWxsZXQgU3R1ZGlvIDIwMjY=',
        error: '',
        copied: false,
        encode() {
            this.error = '';
            try {
                if (this.mode === 'base64') {
                    const bytes = new TextEncoder().encode(this.plain);
                    let bin = '';
                    bytes.forEach(b => bin += String.fromCharCode(b));
                    this.encoded = btoa(bin);
                } else {
                    this.encoded = encodeURIComponent(this.plain);
                }
            } catch (e) { this.error = 'Encoding error: ' + e.message; }
        },
        decode() {
            this.error = '';
            try {
                if (this.mode === 'base64') {
                    const bin = atob(this.encoded.trim());
                    const bytes = Uint8Array.from(bin, c => c.charCodeAt(0));
                    this.plain = new TextDecoder().decode(bytes);
                } else {
                    this.plain = decodeURIComponent(this.encoded);
                }
            } catch (e) { this.error = 'Invalid encoded input.'; }
        },
        copy() {
            navigator.clipboard.writeText(this.encoded);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        }
    };
}
</script>
@endpush
@endsection
