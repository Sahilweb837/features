@extends('layouts.app')

@section('title', 'Lorem Ipsum Generator — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="loremStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Utility Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Lorem Ipsum Generator</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Generate clean editorial placeholder text in paragraphs, sentences, or HTML blocks.</p>
    </div>

    <div class="studio-card p-6 space-y-5">
        <div class="flex flex-wrap items-center gap-3">
            <input x-model.number="count" type="number" min="1" max="20" class="studio-input !w-24 font-mono">
            <select x-model="unit" class="studio-input !w-44">
                <option value="paragraphs">Paragraphs</option>
                <option value="sentences">Sentences</option>
                <option value="html">HTML &lt;p&gt; Tags</option>
            </select>
            <button type="button" @click="generate()" class="studio-btn-primary text-xs">Regenerate</button>
            <button type="button" @click="copy()" class="studio-btn-secondary text-xs ml-auto" x-text="copied ? 'Copied!' : 'Copy Text'"></button>
        </div>

        <textarea x-model="output" rows="12" readonly class="studio-input font-sans text-sm leading-relaxed"></textarea>
    </div>
</div>

@push('scripts')
<script>
function loremStudio() {
    const bank = [
        'Precision craft begins with removing everything unnecessary until only clarity remains.',
        'Warm espresso tones and crisp alabaster surfaces anchor modern editorial interfaces.',
        'Every calculation, audit, and conversion executes cleanly with predictable latency.',
        'Structured typography pairs high-contrast serifs with tabular monospace numerals.',
        'Sustainable software favors simple data models, strict validation, and zero bloat.',
        'Thoughtful defaults save hours across daily engineering and publishing workflows.'
    ];
    return {
        count: 3,
        unit: 'paragraphs',
        output: '',
        copied: false,
        init() { this.generate(); },
        generate() {
            const n = Math.min(20, Math.max(1, Number(this.count) || 3));
            const items = [];
            for (let i = 0; i < n; i++) {
                if (this.unit === 'sentences') {
                    items.push(bank[i % bank.length]);
                } else {
                    const p = [bank[i % bank.length], bank[(i + 2) % bank.length], bank[(i + 4) % bank.length]].join(' ');
                    items.push(this.unit === 'html' ? `<p>${p}</p>` : p);
                }
            }
            this.output = items.join(this.unit === 'sentences' ? ' ' : '\n\n');
        },
        copy() {
            navigator.clipboard.writeText(this.output);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        }
    };
}
</script>
@endpush
@endsection
