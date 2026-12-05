@extends('layouts.app')

@section('title', $meta['name'] . ' — ToolsWallet')
@section('breadcrumb', $categoryLabel . ' › ' . $meta['name'])

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10"
     x-data="toolStudioEngine('{{ $meta['slug'] }}', '{{ $meta['engine'] }}', '{{ $meta['engine_mode'] }}', '{{ route('tools.studio.log', ['slug' => $meta['slug']]) }}')">

    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">{{ $categoryLabel }}</span>
            <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">{{ $meta['name'] }}</h1>
            <p class="text-sm text-coco-600 dark:text-coco-300 mt-2 max-w-2xl">{{ $meta['description'] }}</p>
        </div>
        @if($tool)
            <span class="font-mono text-xs text-coco-400 tabular-nums shrink-0">{{ number_format($tool->usage_count) }} runs</span>
        @endif
    </div>

    <!-- Interactive Studio Canvas -->
    <div class="studio-card p-6 space-y-5">
        <!-- File Upload (for media/data tools when applicable) -->
        <template x-if="needsFile()">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5" x-text="fileLabel()"></label>
                <input type="file" :accept="fileAccept()" @change="onFile($event)" class="studio-input text-xs">
            </div>
        </template>

        <!-- Dynamic Parameters / Controls -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4" x-show="controls().length > 0">
            <template x-for="ctrl in controls()" :key="ctrl.key">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5" x-text="ctrl.label"></label>
                    <template x-if="ctrl.type === 'select'">
                        <select x-model="params[ctrl.key]" @change="run()" class="studio-input text-xs font-mono">
                            <template x-for="opt in ctrl.options" :key="opt">
                                <option :value="opt" x-text="opt"></option>
                            </template>
                        </select>
                    </template>
                    <template x-if="ctrl.type !== 'select'">
                        <input x-model="params[ctrl.key]" @input="run()" :type="ctrl.type" :placeholder="ctrl.placeholder || ''" class="studio-input text-xs font-mono">
                    </template>
                </div>
            </template>
        </div>

        <!-- Primary Input / Secondary Input (for diff, find/replace, hmac, contrast, etc.) -->
        <template x-if="needsTextInput()">
            <div :class="needsSecondInput() ? 'grid grid-cols-1 md:grid-cols-2 gap-4' : ''">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5" x-text="inputLabel()"></label>
                    <textarea x-model="input" @input="run()" rows="7" class="studio-input font-mono text-xs leading-relaxed" :placeholder="inputPlaceholder()"></textarea>
                </div>
                <template x-if="needsSecondInput()">
                    <div>
                        <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5" x-text="secondLabel()"></label>
                        <textarea x-model="input2" @input="run()" rows="7" class="studio-input font-mono text-xs leading-relaxed" :placeholder="secondPlaceholder()"></textarea>
                    </div>
                </template>
            </div>
        </template>

        <!-- Action Bar -->
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" @click="run(true)" class="studio-btn-primary text-xs">Run / Refresh</button>
            <button type="button" x-show="output !== ''" @click="copyOutput()" class="studio-btn-secondary text-xs" x-text="copied ? 'Copied!' : 'Copy Output'"></button>
            <button type="button" x-show="downloadUrl !== '' || output !== ''" @click="downloadResult()" class="studio-btn-secondary text-xs">Download</button>
            <span x-show="statusText" x-text="statusText" class="ml-auto font-mono text-xs text-coco-500"></span>
        </div>

        <!-- Live Preview (Color Swatch / Image / Markdown / SERP) -->
        <template x-if="previewHtml !== ''">
            <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border" x-html="previewHtml"></div>
        </template>

        <template x-if="downloadUrl !== ''">
            <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border text-center">
                <img :src="downloadUrl" class="max-h-64 mx-auto rounded-lg">
            </div>
        </template>

        <!-- Primary Output -->
        <template x-if="output !== ''">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Result</label>
                <textarea x-model="output" rows="9" readonly class="studio-input font-mono text-xs bg-obsidian text-alabaster leading-relaxed"></textarea>
            </div>
        </template>

        <p x-show="error" x-text="error" class="text-xs font-mono text-terracotta"></p>
    </div>

    <!-- Related Tools in Same Category -->
    @if($related->isNotEmpty())
        <section class="mt-12 pt-8 border-t border-coco-200/70 dark:border-obsidian-border">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-4">More in {{ $categoryLabel }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($related as $rel)
                    <a href="{{ $rel['route_name'] === 'tools.studio' ? route('tools.studio', ['slug' => $rel['slug']]) : route($rel['route_name']) }}"
                       class="bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border rounded-xl p-4 flex items-center justify-between gap-3 hover:border-coco-400 transition">
                        <div>
                            <div class="text-sm font-semibold">{{ $rel['name'] }}</div>
                            <div class="text-xs text-coco-500 line-clamp-1 mt-0.5">{{ $rel['description'] }}</div>
                        </div>
                        <span class="text-coco-400 text-sm">&#8599;</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- SEO & Editorial Guide -->
    <section class="mt-10 studio-card p-6 sm:p-8 space-y-4 text-sm text-coco-700 dark:text-coco-200 leading-relaxed">
        <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">About {{ $meta['name'] }}</h2>
        <p>{{ $meta['description'] }} Designed for speed and clarity inside the <strong>{{ $categoryLabel }}</strong> desk on ToolsWallet, this utility runs cleanly with zero popups, zero tracking clutter, and instant copy or export actions.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
            <div>
                <h3 class="font-semibold text-obsidian dark:text-alabaster mb-1">How to use</h3>
                <p class="text-xs text-coco-500 dark:text-coco-300">Enter or upload your input above, adjust any options, and click <strong>Run / Refresh</strong>. Results update immediately and can be copied to your clipboard or downloaded in one click.</p>
            </div>
            <div>
                <h3 class="font-semibold text-obsidian dark:text-alabaster mb-1">Privacy &amp; Accuracy</h3>
                <p class="text-xs text-coco-500 dark:text-coco-300">All client-side transformations execute locally in your browser without sending your input to third-party servers.</p>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script src="{{ asset('js/tool-engines.js') }}"></script>
@endpush
@endsection
