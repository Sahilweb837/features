@extends('layouts.app')

@section('title', 'Batch 100-Image Compressor — ToolsWallet')
@section('breadcrumb', 'Image Studio › Batch 100-Image Compressor')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-8 py-10" x-data="batchImageStudio()">
    <div class="mb-8">
        <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Image &amp; PDF Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Batch 100-Image Compressor</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Select up to 100 JPG, PNG, or WebP images at once. Everything compresses locally in your browser and exports as a single ZIP archive.</p>
    </div>

    <div class="studio-card p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div class="md:col-span-2">
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Select Images (Up to 100)</label>
                <input type="file" multiple accept="image/jpeg,image/png,image/webp" @change="handleFiles($event)" class="studio-input text-xs">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Quality (<span x-text="quality"></span>%)</label>
                <input x-model.number="quality" type="range" min="15" max="95" class="w-full accent-coco-600">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Output Format</label>
                <select x-model="format" class="studio-input text-xs font-mono">
                    <option value="image/webp">WebP (Smallest)</option>
                    <option value="image/jpeg">JPEG</option>
                    <option value="image/png">PNG</option>
                </select>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-3">
            <button type="button" @click="compressAll()" :disabled="files.length === 0 || processing" class="studio-btn-primary text-xs">
                <span x-show="!processing" x-text="'Compress ' + files.length + ' Image(s)'"></span>
                <span x-show="processing" x-text="'Compressing ' + doneCount + ' / ' + files.length + '...'"></span>
            </button>

            <button type="button" x-show="results.length > 0 && !processing" @click="downloadZip()" class="studio-btn-secondary text-xs">
                Download All as ZIP (<span x-text="results.length"></span>)
            </button>

            <div x-show="results.length > 0" class="ml-auto font-mono text-xs text-sage">
                Saved <strong x-text="totalSavedPercent() + '%'"></strong>
                (<span x-text="formatKb(totalOriginalBytes())"></span> &rarr; <span x-text="formatKb(totalCompressedBytes())"></span>)
            </div>
        </div>
    </div>

    <div x-show="results.length > 0" class="studio-card overflow-hidden">
        <div class="overflow-x-auto max-h-[32rem]">
            <table class="w-full text-left text-xs">
                <thead class="bg-coco-50 dark:bg-obsidian border-b border-coco-200/70 dark:border-obsidian-border font-mono uppercase text-coco-500">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">File Name</th>
                        <th class="px-4 py-3">Original</th>
                        <th class="px-4 py-3">Compressed</th>
                        <th class="px-4 py-3">Saved</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border">
                    <template x-for="(item, idx) in results" :key="idx">
                        <tr>
                            <td class="px-4 py-2.5 font-mono text-coco-400" x-text="idx + 1"></td>
                            <td class="px-4 py-2.5 font-medium truncate max-w-xs" x-text="item.outName"></td>
                            <td class="px-4 py-2.5 font-mono tabular-nums" x-text="formatKb(item.origSize)"></td>
                            <td class="px-4 py-2.5 font-mono tabular-nums font-semibold" x-text="formatKb(item.newSize)"></td>
                            <td class="px-4 py-2.5 font-mono text-sage" x-text="item.saved + '%'"></td>
                            <td class="px-4 py-2.5 text-right">
                                <a :href="item.url" :download="item.outName" class="font-mono text-coco-600 dark:text-coco-300 hover:underline">Download</a>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    @include('components.tool-seo-guide')
</div>

@push('scripts')
<script>
function batchImageStudio() {
    return {
        files: [],
        results: [],
        quality: 75,
        format: 'image/webp',
        processing: false,
        doneCount: 0,
        handleFiles(e) {
            this.files = Array.from(e.target.files).slice(0, 100);
            this.results = [];
            this.doneCount = 0;
        },
        async compressAll() {
            if (!this.files.length) return;
            this.processing = true;
            this.results = [];
            this.doneCount = 0;
            const ext = this.format === 'image/webp' ? 'webp' : (this.format === 'image/png' ? 'png' : 'jpg');

            for (const file of this.files) {
                const compressed = await this.compressOne(file, this.quality / 100, this.format);
                const base = file.name.replace(/\.[^.]+$/, '');
                const saved = file.size > 0 ? Math.max(0, Math.round((1 - compressed.size / file.size) * 100)) : 0;
                this.results.push({
                    outName: `${base}.${ext}`,
                    origSize: file.size,
                    newSize: compressed.size,
                    saved,
                    blob: compressed,
                    url: URL.createObjectURL(compressed),
                });
                this.doneCount++;
            }
            this.processing = false;
        },
        compressOne(file, q, mime) {
            return new Promise((resolve) => {
                const img = new Image();
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.width;
                    canvas.height = img.height;
                    const ctx = canvas.getContext('2d');
                    if (mime === 'image/jpeg') {
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillRect(0, 0, canvas.width, canvas.height);
                    }
                    ctx.drawImage(img, 0, 0);
                    canvas.toBlob((blob) => resolve(blob || file), mime, q);
                };
                img.onerror = () => resolve(file);
                img.src = URL.createObjectURL(file);
            });
        },
        async downloadZip() {
            const JSZip = await window.loadJSZip();
            const zip = new JSZip();
            this.results.forEach((r) => zip.file(r.outName, r.blob));
            const content = await zip.generateAsync({ type: 'blob' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(content);
            a.download = `toolswallet-batch-${this.results.length}.zip`;
            a.click();
        },
        formatKb(bytes) { return (bytes / 1024).toFixed(1) + ' KB'; },
        totalOriginalBytes() { return this.results.reduce((s, r) => s + r.origSize, 0); },
        totalCompressedBytes() { return this.results.reduce((s, r) => s + r.newSize, 0); },
        totalSavedPercent() {
            const orig = this.totalOriginalBytes();
            return orig > 0 ? Math.max(0, Math.round((1 - this.totalCompressedBytes() / orig) * 100)) : 0;
        }
    };
}
</script>
@endpush
@endsection
