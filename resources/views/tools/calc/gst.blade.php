@extends('layouts.app')

@section('title', 'GST & Tax Calculator — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="gstStudio()">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Calculator Studio</span>
            <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">GST &amp; Tax Calculator</h1>
            <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Calculate inclusive or exclusive GST with instant CGST + SGST split.</p>
        </div>
        <a href="{{ route('tools.calc.suite') }}" class="studio-btn-secondary text-xs">All Calculators &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="studio-card p-6 space-y-5">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Amount (₹)</label>
                <input x-model.number="amount" @input="logOnce()" type="number" min="0" step="0.01" class="studio-input font-mono text-lg">
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Tax Mode</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="mode = 'exclusive'" :class="mode === 'exclusive' ? 'studio-btn-primary' : 'studio-btn-secondary'" class="text-xs">Exclusive (+ GST)</button>
                    <button type="button" @click="mode = 'inclusive'" :class="mode === 'inclusive' ? 'studio-btn-primary' : 'studio-btn-secondary'" class="text-xs">Inclusive (Extract)</button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">GST Slab (%)</label>
                <div class="grid grid-cols-5 gap-2">
                    <template x-for="s in [3, 5, 12, 18, 28]" :key="s">
                        <button type="button" @click="slab = s" :class="slab === s ? 'studio-btn-primary' : 'studio-btn-secondary'" class="!px-2 text-xs font-mono" x-text="s + '%'"></button>
                    </template>
                </div>
            </div>
        </div>

        <div class="studio-card p-6 flex flex-col justify-between space-y-4">
            <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian">
                <div class="font-mono text-xs uppercase text-coco-500">Base Amount</div>
                <div class="font-mono text-2xl font-bold mt-1 tabular-nums" x-text="'₹' + base().toFixed(2)"></div>
            </div>
            <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian flex justify-between items-center">
                <div>
                    <div class="font-mono text-xs uppercase text-coco-500">Total GST (<span x-text="slab"></span>%)</div>
                    <div class="font-mono text-2xl font-bold text-coco-600 dark:text-coco-300 mt-1 tabular-nums" x-text="'₹' + gst().toFixed(2)"></div>
                </div>
                <div class="text-right font-mono text-xs text-coco-500 space-y-1">
                    <div>CGST: <strong class="text-obsidian dark:text-alabaster" x-text="'₹' + (gst()/2).toFixed(2)"></strong></div>
                    <div>SGST: <strong class="text-obsidian dark:text-alabaster" x-text="'₹' + (gst()/2).toFixed(2)"></strong></div>
                </div>
            </div>
            <div class="p-4 rounded-xl bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian">
                <div class="font-mono text-xs uppercase opacity-75">Net Payable Amount</div>
                <div class="font-serif text-4xl mt-1 tabular-nums" x-text="'₹' + total().toFixed(2)"></div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function gstStudio() {
    return {
        amount: 10000,
        slab: 18,
        mode: 'exclusive',
        logged: false,
        base() {
            const a = Number(this.amount) || 0;
            return this.mode === 'exclusive' ? a : a / (1 + this.slab / 100);
        },
        gst() {
            const a = Number(this.amount) || 0;
            return this.mode === 'exclusive' ? a * (this.slab / 100) : a - this.base();
        },
        total() {
            return this.mode === 'exclusive' ? this.base() + this.gst() : (Number(this.amount) || 0);
        },
        logOnce() {
            if (this.logged) return;
            this.logged = true;
            fetch('{{ route("tools.calc.log") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ slug: 'calc-gst', type: 'gst' })
            }).catch(() => {});
        }
    };
}
</script>
@endpush
@endsection
