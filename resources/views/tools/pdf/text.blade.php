@extends('layouts.app')

@section('title', 'Markdown & Text to PDF — ToolsWallet')
@section('breadcrumb', 'Image & PDF Studio › Text to PDF')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-8 py-10" x-data="textToPdfStudio()">
    <div class="mb-8">
        <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Image &amp; PDF Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Text &amp; Notes to PDF</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Turn structured notes, reports, or plain text into a crisp multi-page PDF document.</p>
    </div>

    <div class="studio-card p-6 space-y-4">
        <div>
            <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Document Title</label>
            <input x-model="title" type="text" class="studio-input font-serif text-lg">
        </div>
        <div>
            <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Content</label>
            <textarea x-model="body" rows="12" class="studio-input font-mono text-xs leading-relaxed"></textarea>
        </div>
        <button type="button" @click="exportPdf()" class="studio-btn-primary text-xs">Download PDF Document</button>
    </div>
</div>

@push('scripts')
<script>
function textToPdfStudio() {
    return {
        title: 'ToolsWallet Project Brief',
        body: 'Executive Summary\n\nAll calculations, audits, and document conversions are processed cleanly with zero clutter.\n\n1. Verify SEO meta tags and canonical URLs.\n2. Compress images before publishing.\n3. Export structured reports for stakeholders.',
        async exportPdf() {
            const jsPDF = await window.loadJsPDF();
            const doc = new jsPDF({ unit: 'mm', format: 'a4' });
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(18);
            doc.text(this.title || 'Document', 15, 22);

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(11);
            const lines = doc.splitTextToSize(this.body || '', 180);
            let y = 34;
            lines.forEach((line) => {
                if (y > 280) {
                    doc.addPage();
                    y = 20;
                }
                doc.text(line, 15, y);
                y += 6;
            });
            doc.save('toolswallet-document.pdf');
        }
    };
}
</script>
@endpush
@endsection
