@extends('layouts.app')

@section('title', 'Image Target-KB Reducer — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="imageReducer()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Image Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Image Target-KB Reducer</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Shrink any image to an exact KB target (e.g. 20 KB, 50 KB, 100 KB) for government portals, job applications, or avatars.</p>
    </div>

    <div class="studio-card p-6 sm:p-8 space-y-6">
        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Select Image (Max {{ $maxMb }}MB)</label>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="file = $event.target.files[0]" required class="studio-input">
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Target Size (KB)</label>
                <div class="flex flex-wrap gap-2 mb-3">
                    <template x-for="preset in [20, 50, 100, 200, 500]" :key="preset">
                        <button type="button" @click="targetKb = preset"
                                :class="Number(targetKb) === preset ? 'bg-obsidian text-alabaster-pure dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-100 dark:bg-obsidian-elevated'"
                                class="px-3 py-1.5 rounded-lg font-mono text-xs font-semibold" x-text="preset + ' KB'"></button>
                    </template>
                </div>
                <input type="number" min="5" max="5000" x-model="targetKb" required class="studio-input font-mono">
            </div>

            <button type="submit" :disabled="loading" class="studio-btn-primary">
                <span x-show="!loading">Reduce to Target KB</span>
                <span x-show="loading">Optimizing...</span>
            </button>
        </form>

        <p x-show="error" x-text="error" class="text-sm text-terracotta"></p>

        <template x-if="result">
            <div class="p-5 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="space-y-1 font-mono text-xs">
                    <div class="text-sm font-sans font-semibold">Reduced Successfully</div>
                    <div>Original: <strong x-text="result.original_kb + ' KB'"></strong> &rarr; Final: <strong class="text-sage" x-text="result.new_kb + ' KB'"></strong></div>
                    <div class="text-coco-500" x-text="'Format: ' + result.ext.toUpperCase() + ' · Saved ' + result.saved_percent + '%'"></div>
                </div>
                <a :href="result.download_url" class="studio-btn-primary shrink-0">Download File</a>
            </div>
        </template>
    </div>

    @include('components.tool-seo-guide')
</div>

@push('scripts')
<script>
function imageReducer() {
    return {
        file: null,
        targetKb: 50,
        loading: false,
        error: '',
        result: null,
        async submit() {
            if (!this.file) return;
            this.loading = true;
            this.error = '';
            const fd = new FormData();
            fd.append('image', this.file);
            fd.append('target_kb', this.targetKb);

            try {
                const res = await fetch('{{ route("tools.image.reduce.run") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: fd
                });
                const data = await res.json();
                if (!res.ok || !data.ok) this.error = data.message || 'Reduction failed.';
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
