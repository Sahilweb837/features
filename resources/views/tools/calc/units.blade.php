@extends('layouts.app')

@section('title', 'Unit & Data Converter — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="unitStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Calculator Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Unit &amp; Data Converter</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Instant conversion for Length, Weight, Temperature, and Digital Storage.</p>
    </div>

    <div class="studio-card p-6 space-y-6">
        <div class="flex flex-wrap gap-2">
            <template x-for="cat in ['length', 'weight', 'storage', 'temperature']" :key="cat">
                <button type="button" @click="setCategory(cat)" :class="category === cat ? 'studio-btn-primary' : 'studio-btn-secondary'" class="capitalize text-xs" x-text="cat"></button>
            </template>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Value</label>
                <input x-model.number="val" @input="logOnce()" type="number" step="any" class="studio-input font-mono text-lg">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">From</label>
                <select x-model="from" class="studio-input font-mono">
                    <template x-for="u in unitList()" :key="u"><option :value="u" x-text="u"></option></template>
                </select>
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">To</label>
                <select x-model="to" class="studio-input font-mono">
                    <template x-for="u in unitList()" :key="u"><option :value="u" x-text="u"></option></template>
                </select>
            </div>
        </div>

        <div class="p-6 rounded-xl bg-coco-50 dark:bg-obsidian">
            <span class="font-mono text-xs uppercase text-coco-500">Converted Output</span>
            <div class="font-serif text-5xl mt-1 tabular-nums" x-text="convert() + ' ' + to"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function unitStudio() {
    const factors = {
        length: { m: 1, km: 1000, cm: 0.01, mm: 0.001, mile: 1609.344, ft: 0.3048, inch: 0.0254 },
        weight: { kg: 1, g: 0.001, mg: 0.000001, lb: 0.45359237, oz: 0.0283495 },
        storage: { B: 1, KB: 1024, MB: 1048576, GB: 1073741824, TB: 1099511627776 },
        temperature: { C: 1, F: 1, K: 1 }
    };
    return {
        category: 'length',
        val: 1,
        from: 'km',
        to: 'mile',
        logged: false,
        unitList() { return Object.keys(factors[this.category]); },
        setCategory(cat) {
            this.category = cat;
            const keys = this.unitList();
            this.from = keys[0];
            this.to = keys[1] || keys[0];
        },
        convert() {
            const v = Number(this.val) || 0;
            if (this.category === 'temperature') {
                let c = this.from === 'C' ? v : (this.from === 'F' ? (v - 32) * 5 / 9 : v - 273.15);
                let out = this.to === 'C' ? c : (this.to === 'F' ? (c * 9 / 5) + 32 : c + 273.15);
                return out.toFixed(2);
            }
            const base = v * factors[this.category][this.from];
            const out = base / factors[this.category][this.to];
            return Number(out.toFixed(6)).toString();
        },
        logOnce() {
            if (this.logged) return;
            this.logged = true;
            fetch('{{ route("tools.calc.log") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ slug: 'calc-units', type: this.category })
            }).catch(() => {});
        }
    };
}
</script>
@endpush
@endsection
