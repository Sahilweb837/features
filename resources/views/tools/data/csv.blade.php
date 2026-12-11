@extends('layouts.app')

@section('title', 'CSV & TSV File Viewer — ToolsWallet')
@section('breadcrumb', 'CSV & Data › Sheet Viewer')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-8 py-10" x-data="csvViewerStudio()">
    <div class="mb-8">
        <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">CSV &amp; Data Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">CSV &amp; TSV File Viewer</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Open a <code class="font-mono">.csv</code> or <code class="font-mono">.tsv</code> text file, or paste rows to search, sort, and export filtered data as CSV or JSON. Native Excel workbooks are not supported.</p>
    </div>

    <div class="studio-card p-6 mb-6 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Upload CSV / TSV File</label>
                <input type="file" accept=".csv,.tsv,.txt" @change="loadFile($event)" class="studio-input text-xs">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Search Rows</label>
                <input x-model="query" type="text" placeholder="Filter table..." class="studio-input text-xs">
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="exportJson()" class="studio-btn-secondary text-xs">Export JSON</button>
                <button type="button" @click="exportCsv()" class="studio-btn-primary text-xs">Download CSV</button>
            </div>
        </div>

        <textarea x-model="raw" @input="parse()" rows="4" class="studio-input font-mono text-xs" placeholder="Or paste CSV/TSV rows here..."></textarea>
    </div>

    <div class="studio-card overflow-hidden">
        <div class="px-5 py-3 border-b border-coco-200/70 dark:border-obsidian-border flex justify-between text-xs font-mono text-coco-500">
            <span>Rows: <strong class="text-obsidian dark:text-alabaster" x-text="filteredRows().length"></strong></span>
            <span>Columns: <strong class="text-obsidian dark:text-alabaster" x-text="headers.length"></strong></span>
        </div>
        <div class="overflow-x-auto max-h-[30rem]">
            <table class="w-full text-left text-xs">
                <thead class="bg-coco-50 dark:bg-obsidian border-b border-coco-200/70 dark:border-obsidian-border font-mono uppercase text-coco-600 dark:text-coco-300">
                    <tr>
                        <template x-for="(h, colIdx) in headers" :key="colIdx">
                            <th @click="sortBy(colIdx)" class="px-4 py-3 cursor-pointer hover:text-obsidian dark:hover:text-alabaster select-none">
                                <span x-text="h"></span>
                                <span x-show="sortCol === colIdx" x-text="sortAsc ? '↑' : '↓'"></span>
                            </th>
                        </template>
                    </tr>
                </thead>
                <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border">
                    <template x-for="(row, rIdx) in filteredRows()" :key="rIdx">
                        <tr class="hover:bg-coco-50/50 dark:hover:bg-obsidian/40">
                            <template x-for="(cell, cIdx) in row" :key="cIdx">
                                <td class="px-4 py-2.5 font-mono text-xs whitespace-nowrap" x-text="cell"></td>
                            </template>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>

<section id="faq" class="max-w-6xl mx-auto px-4 sm:px-8 pb-10" aria-labelledby="csv-faq-title">
    <h2 id="csv-faq-title" class="font-serif text-3xl text-obsidian dark:text-alabaster mb-5">CSV and TSV viewer questions</h2>
    <div class="space-y-3">
        <details class="studio-card rounded-xl p-5"><summary class="font-semibold cursor-pointer">Which file types does the viewer accept?</summary><p class="mt-3 text-sm text-coco-700 dark:text-coco-300">The file picker accepts CSV, TSV, and TXT text files. It does not open native Excel XLS or XLSX workbooks.</p></details>
        <details class="studio-card rounded-xl p-5"><summary class="font-semibold cursor-pointer">How do I search and sort rows?</summary><p class="mt-3 text-sm text-coco-700 dark:text-coco-300">Load or paste delimited text, type in Search Rows to filter, and select a column heading to sort. Export the displayed rows as CSV or JSON.</p></details>
        <details class="studio-card rounded-xl p-5"><summary class="font-semibold cursor-pointer">Does the viewer upload my file?</summary><p class="mt-3 text-sm text-coco-700 dark:text-coco-300">The selected text file is read with the browser FileReader API on this page. Review the privacy policy before entering sensitive data.</p></details>
    </div>
</section>

@push('scripts')
<script>
function csvViewerStudio() {
    return {
        raw: "Name,Category,Plan,Monthly_Visits\nSEO Audit,SEO,Free,42500\nBatch Compressor,Image,Free,31200\nHindi Typing,Typing,Free,28900\nEMI Calculator,Finance,Free,19400",
        headers: [],
        rows: [],
        query: '',
        sortCol: null,
        sortAsc: true,
        init() { this.parse(); },
        loadFile(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => { this.raw = ev.target.result; this.parse(); };
            reader.readAsText(file);
        },
        parse() {
            const lines = this.raw.trim().split(/\r?\n/).filter(Boolean);
            if (!lines.length) { this.headers = []; this.rows = []; return; }
            const sep = lines[0].includes('\t') && !lines[0].includes(',') ? '\t' : ',';
            const splitRow = (line) => {
                const out = []; let cur = '', inQ = false;
                for (let i = 0; i < line.length; i++) {
                    const ch = line[i];
                    if (ch === '"') { inQ = !inQ; }
                    else if (ch === sep && !inQ) { out.push(cur.trim()); cur = ''; }
                    else { cur += ch; }
                }
                out.push(cur.trim());
                return out;
            };
            this.headers = splitRow(lines[0]);
            this.rows = lines.slice(1).map(splitRow);
        },
        filteredRows() {
            const q = this.query.toLowerCase();
            let list = q ? this.rows.filter(r => r.some(c => c.toLowerCase().includes(q))) : [...this.rows];
            if (this.sortCol !== null) {
                const col = this.sortCol;
                list.sort((a, b) => {
                    const va = a[col] ?? '', vb = b[col] ?? '';
                    const na = Number(va), nb = Number(vb);
                    const cmp = (!isNaN(na) && !isNaN(nb) && va !== '' && vb !== '') ? na - nb : va.localeCompare(vb);
                    return this.sortAsc ? cmp : -cmp;
                });
            }
            return list;
        },
        sortBy(idx) {
            if (this.sortCol === idx) this.sortAsc = !this.sortAsc;
            else { this.sortCol = idx; this.sortAsc = true; }
        },
        exportJson() {
            const data = this.filteredRows().map(r => Object.fromEntries(this.headers.map((h, i) => [h, r[i] ?? ''])));
            const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
            const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'sheet.json'; a.click();
        },
        exportCsv() {
            const lines = [this.headers, ...this.filteredRows()].map(r => r.map(c => `"${String(c).replace(/"/g, '""')}"`).join(','));
            const blob = new Blob([lines.join('\n')], { type: 'text/csv' });
            const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'sheet.csv'; a.click();
        }
    };
}
</script>
@endpush
@endsection
