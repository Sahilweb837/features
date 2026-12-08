@extends('layouts.app')

@section('title', 'Image Compressor — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="imageTool('{{ route('tools.image.compress.run') }}', { quality: 75 })">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Image Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Image Compressor</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Compress JPG, PNG, and WebP images up to {{ $maxMb }}MB. EXIF metadata is automatically stripped for privacy.</p>
    </div>

    <div class="studio-card p-6 sm:p-8 space-y-6">
        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Select Image (JPG / PNG / WebP)</label>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="file = $event.target.files[0]" required class="studio-input">
            </div>

            <div>
                <div class="flex justify-between text-xs font-mono mb-2">
                    <span class="uppercase text-coco-500">Compression Quality</span>
                    <span class="font-bold text-coco-600 dark:text-coco-300" x-text="options.quality + '%'"></span>
                </div>
                <input type="range" min="10" max="100" x-model="options.quality" class="w-full accent-coco-600">
            </div>

            <button type="submit" :disabled="loading" class="studio-btn-primary">
                <span x-show="!loading">Compress Image</span>
                <span x-show="loading">Processing...</span>
            </button>
        </form>

        <p x-show="error" x-text="error" class="text-sm text-terracotta"></p>

        <template x-if="result">
            <div class="p-5 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="space-y-1 font-mono text-xs">
                    <div class="text-sm font-sans font-semibold text-obsidian dark:text-alabaster">Compression Complete</div>
                    <div>Original: <strong x-text="result.original_kb + ' KB'"></strong> &rarr; Compressed: <strong class="text-sage" x-text="result.new_kb + ' KB'"></strong></div>
                    <div class="text-coco-600 dark:text-coco-300">Saved <strong x-text="result.saved_percent + '%'"></strong> &middot; <span x-text="result.width + '×' + result.height + ' px'"></span></div>
                </div>
                <a :href="result.download_url" class="studio-btn-primary shrink-0">Download Image</a>
            </div>
        </template>
    </div>

    @include('components.tool-seo-guide')
</div>

@push('scripts')
<script>
function imageTool(endpoint, defaultOptions) {
    return {
        file: null,
        options: defaultOptions,
        loading: false,
        error: '',
        result: null,
        async submit() {
            if (!this.file) return;
            this.loading = true;
            this.error = '';
            const fd = new FormData();
            fd.append('image', this.file);
            Object.entries(this.options).forEach(([k, v]) => fd.append(k, v));

            try {
                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: fd
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.error = data.message || 'Image processing failed.';
                } else {
                    this.result = data.result;
                }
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
