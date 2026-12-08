@extends('layouts.app')

@section('title', 'Image Format Converter — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="imageConverter()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Image Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Image Format Converter</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Convert cleanly between JPG, PNG, and WebP with automatic EXIF metadata removal.</p>
    </div>

    <div class="studio-card p-6 sm:p-8 space-y-6">
        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Select Source Image (Max {{ $maxMb }}MB)</label>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="file = $event.target.files[0]" required class="studio-input">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Target Format</label>
                    <select x-model="format" class="studio-input font-mono">
                        <option value="webp">WebP (Modern Web)</option>
                        <option value="jpg">JPG (Universal)</option>
                        <option value="png">PNG (Lossless / Alpha)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Quality (<span x-text="quality"></span>%)</label>
                    <input type="range" min="10" max="100" x-model="quality" class="w-full accent-coco-600 mt-2">
                </div>
            </div>

            <button type="submit" :disabled="loading" class="studio-btn-primary">
                <span x-show="!loading">Convert Image</span>
                <span x-show="loading">Converting...</span>
            </button>
        </form>

        <p x-show="error" x-text="error" class="text-sm text-terracotta"></p>

        <template x-if="result">
            <div class="p-5 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="space-y-1 font-mono text-xs">
                    <div class="text-sm font-sans font-semibold">Converted to <span x-text="result.ext.toUpperCase()"></span></div>
                    <div>Size: <strong class="text-sage" x-text="result.new_kb + ' KB'"></strong> (was <span x-text="result.original_kb + ' KB'"></span>)</div>
                </div>
                <a :href="result.download_url" class="studio-btn-primary shrink-0">Download <span x-text="result.ext.toUpperCase()"></span></a>
            </div>
        </template>
    </div>

    @include('components.tool-seo-guide')
</div>

@push('scripts')
<script>
function imageConverter() {
    return {
        file: null,
        format: 'webp',
        quality: 85,
        loading: false,
        error: '',
        result: null,
        async submit() {
            if (!this.file) return;
            this.loading = true;
            this.error = '';
            const fd = new FormData();
            fd.append('image', this.file);
            fd.append('format', this.format);
            fd.append('quality', this.quality);

            try {
                const res = await fetch('{{ route("tools.image.convert.run") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: fd
                });
                const data = await res.json();
                if (!res.ok || !data.ok) this.error = data.message || 'Conversion failed.';
                else this.result = data.result;
            } catch (e) {
                this.error = 'Upload failed.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
@endsection
