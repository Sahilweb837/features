@extends('layouts.app')

@section('title', 'Images to PDF Converter — ToolsWallet')
@section('breadcrumb', 'Image & PDF Studio › Images to PDF')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10" x-data="imagesToPdfStudio()">
    <div class="mb-8">
        <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Image &amp; PDF Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Images to PDF Converter</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Combine multiple JPG, PNG, or WebP images into a clean, multi-page PDF document.</p>
    </div>

    <div class="studio-card p-6 space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div class="md:col-span-2">
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Select Images</label>
                <input type="file" multiple accept="image/jpeg,image/png,image/webp" @change="addFiles($event)" class="studio-input text-xs">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Page Size</label>
                <select x-model="pageSize" class="studio-input text-xs font-mono">
                    <option value="a4">A4 Portrait</option>
                    <option value="letter">US Letter</option>
                </select>
            </div>
        </div>

        <div x-show="images.length > 0" class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
            <template x-for="(img, idx) in images" :key="idx">
                <div class="p-2 rounded-xl border border-coco-200 dark:border-obsidian-border bg-coco-50 dark:bg-obsidian text-center">
                    <img :src="img.preview" class="w-full h-28 object-contain rounded-lg mb-2">
                    <div class="text-[11px] font-mono truncate" x-text="img.name"></div>
                    <button type="button" @click="images.splice(idx, 1)" class="text-[10px] text-terracotta font-mono mt-1 hover:underline">Remove</button>
                </div>
            </template>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" @click="buildPdf()" :disabled="images.length === 0 || building" class="studio-btn-primary text-xs">
                <span x-show="!building" x-text="'Generate PDF (' + images.length + ' pages)'"></span>
                <span x-show="building">Building PDF...</span>
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function imagesToPdfStudio() {
    return {
        images: [],
        pageSize: 'a4',
        building: false,
        addFiles(e) {
            Array.from(e.target.files).forEach((file) => {
                const reader = new FileReader();
                reader.onload = (ev) => this.images.push({ name: file.name, preview: ev.target.result });
                reader.readAsDataURL(file);
            });
        },
        async buildPdf() {
            if (!this.images.length) return;
            this.building = true;
            const jsPDF = await window.loadJsPDF();
            const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: this.pageSize });
            const pageW = doc.internal.pageSize.getWidth();
            const pageH = doc.internal.pageSize.getHeight();
            const margin = 10;

            for (let i = 0; i < this.images.length; i++) {
                if (i > 0) doc.addPage();
                const dims = await this.loadImg(this.images[i].preview);
                const maxW = pageW - margin * 2;
                const maxH = pageH - margin * 2;
                const ratio = Math.min(maxW / dims.w, maxH / dims.h);
                const w = dims.w * ratio;
                const h = dims.h * ratio;
                const x = (pageW - w) / 2;
                const y = (pageH - h) / 2;
                doc.addImage(dims.dataUrl, 'JPEG', x, y, w, h);
            }
            doc.save('toolswallet-images.pdf');
            this.building = false;
        },
        loadImg(src) {
            return new Promise((resolve) => {
                const img = new Image();
                img.onload = () => {
                    const c = document.createElement('canvas');
                    c.width = img.width;
                    c.height = img.height;
                    const ctx = c.getContext('2d');
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillRect(0, 0, c.width, c.height);
                    ctx.drawImage(img, 0, 0);
                    resolve({ w: img.width, h: img.height, dataUrl: c.toDataURL('image/jpeg', 0.9) });
                };
                img.src = src;
            });
        }
    };
}
</script>
@endpush
@endsection
