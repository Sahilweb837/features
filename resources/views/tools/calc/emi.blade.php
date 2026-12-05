@extends('layouts.app')

@section('title', 'EMI & Loan Calculator — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="emiStudio()">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Calculator Studio</span>
            <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">EMI &amp; Loan Calculator</h1>
            <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Compute monthly installments, total interest cost, and principal-to-interest ratio.</p>
        </div>
        <a href="{{ route('tools.calc.suite') }}" class="studio-btn-secondary text-xs">All Calculators &rarr;</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="studio-card p-6 lg:col-span-5 space-y-5">
            <div>
                <div class="flex justify-between text-xs font-mono uppercase text-coco-500 mb-1.5">
                    <span>Loan Principal</span>
                    <span class="text-obsidian dark:text-alabaster font-bold" x-text="'₹' + Number(principal).toLocaleString('en-IN')"></span>
                </div>
                <input x-model.number="principal" @input="logOnce('emi')" type="number" min="1000" step="1000" class="studio-input font-mono">
                <input x-model.number="principal" type="range" min="10000" max="10000000" step="10000" class="w-full mt-2 accent-coco-600">
            </div>

            <div>
                <div class="flex justify-between text-xs font-mono uppercase text-coco-500 mb-1.5">
                    <span>Annual Interest Rate (%)</span>
                    <span class="text-obsidian dark:text-alabaster font-bold" x-text="rate + '%'"></span>
                </div>
                <input x-model.number="rate" @input="logOnce('emi')" type="number" min="0.1" max="50" step="0.1" class="studio-input font-mono">
                <input x-model.number="rate" type="range" min="1" max="30" step="0.1" class="w-full mt-2 accent-coco-600">
            </div>

            <div>
                <div class="flex justify-between text-xs font-mono uppercase text-coco-500 mb-1.5">
                    <span>Tenure (Years)</span>
                    <span class="text-obsidian dark:text-alabaster font-bold" x-text="years + ' yrs (' + (years * 12) + ' mo)'"></span>
                </div>
                <input x-model.number="years" @input="logOnce('emi')" type="number" min="1" max="40" class="studio-input font-mono">
                <input x-model.number="years" type="range" min="1" max="30" step="1" class="w-full mt-2 accent-coco-600">
            </div>
        </div>

        <div class="lg:col-span-7 space-y-5">
            <div class="studio-card p-6">
                <span class="font-mono text-xs uppercase tracking-widest text-coco-500">Monthly EMI</span>
                <div class="font-serif text-5xl sm:text-6xl text-coco-600 dark:text-coco-300 mt-2 tabular-nums" x-text="'₹' + emi().toLocaleString('en-IN')"></div>

                <div class="grid grid-cols-3 gap-3 mt-6 pt-6 border-t border-coco-100 dark:border-obsidian-border">
                    <div>
                        <div class="font-mono text-[11px] uppercase text-coco-500">Principal</div>
                        <div class="font-mono text-lg font-bold tabular-nums mt-1" x-text="'₹' + Number(principal).toLocaleString('en-IN')"></div>
                    </div>
                    <div>
                        <div class="font-mono text-[11px] uppercase text-coco-500">Total Interest</div>
                        <div class="font-mono text-lg font-bold text-terracotta tabular-nums mt-1" x-text="'₹' + totalInterest().toLocaleString('en-IN')"></div>
                    </div>
                    <div>
                        <div class="font-mono text-[11px] uppercase text-coco-500">Total Payable</div>
                        <div class="font-mono text-lg font-bold tabular-nums mt-1" x-text="'₹' + totalPayable().toLocaleString('en-IN')"></div>
                    </div>
                </div>

                <!-- Visual Principal vs Interest Bar -->
                <div class="mt-6">
                    <div class="flex justify-between font-mono text-[11px] text-coco-500 mb-1.5">
                        <span x-text="'Principal ' + principalShare() + '%'"></span>
                        <span x-text="'Interest ' + (100 - principalShare()) + '%'"></span>
                    </div>
                    <div class="h-3 rounded-full overflow-hidden bg-coco-100 dark:bg-obsidian flex">
                        <div class="bg-obsidian dark:bg-coco-300 transition-all" :style="'width:' + principalShare() + '%'"></div>
                        <div class="bg-coco-500 flex-1"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function emiStudio() {
    return {
        principal: 500000,
        rate: 8.5,
        years: 5,
        logged: false,
        emi() {
            const p = Number(this.principal) || 0;
            const r = (Number(this.rate) || 0) / 12 / 100;
            const n = (Number(this.years) || 1) * 12;
            if (r === 0) return Math.round(p / n);
            return Math.round(p * r * Math.pow(1 + r, n) / (Math.pow(1 + r, n) - 1));
        },
        totalPayable() { return this.emi() * (Number(this.years) || 1) * 12; },
        totalInterest() { return Math.max(0, this.totalPayable() - (Number(this.principal) || 0)); },
        principalShare() {
            const tot = this.totalPayable();
            return tot > 0 ? Math.round((Number(this.principal) / tot) * 100) : 100;
        },
        logOnce(type) {
            if (this.logged) return;
            this.logged = true;
            fetch('{{ route("tools.calc.log") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ slug: 'calc-emi', type })
            }).catch(() => {});
        }
    };
}
</script>
@endpush
@endsection
