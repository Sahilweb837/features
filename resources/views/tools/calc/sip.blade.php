@extends('layouts.app')

@section('title', 'SIP & Wealth Calculator — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="sipStudio()">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Calculator Studio</span>
            <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">SIP &amp; Wealth Calculator</h1>
            <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Project systematic investment plan returns and compounding growth over time.</p>
        </div>
        <a href="{{ route('tools.calc.suite') }}" class="studio-btn-secondary text-xs">All Calculators &rarr;</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="studio-card p-6 lg:col-span-5 space-y-5">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Monthly Investment (₹)</label>
                <input x-model.number="monthly" @input="logOnce()" type="number" min="500" step="500" class="studio-input font-mono">
                <input x-model.number="monthly" type="range" min="500" max="200000" step="500" class="w-full mt-2 accent-coco-600">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Expected Annual Return (%)</label>
                <input x-model.number="rate" @input="logOnce()" type="number" min="1" max="40" step="0.5" class="studio-input font-mono">
                <input x-model.number="rate" type="range" min="1" max="30" step="0.5" class="w-full mt-2 accent-coco-600">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Investment Horizon (Years)</label>
                <input x-model.number="years" @input="logOnce()" type="number" min="1" max="50" class="studio-input font-mono">
                <input x-model.number="years" type="range" min="1" max="40" step="1" class="w-full mt-2 accent-coco-600">
            </div>
        </div>

        <div class="studio-card p-6 lg:col-span-7 flex flex-col justify-between">
            <div>
                <span class="font-mono text-xs uppercase tracking-widest text-coco-500">Projected Maturity Value</span>
                <div class="font-serif text-5xl sm:text-6xl text-sage mt-2 tabular-nums" x-text="'₹' + futureValue().toLocaleString('en-IN')"></div>
            </div>

            <div class="grid grid-cols-2 gap-4 mt-8 pt-6 border-t border-coco-100 dark:border-obsidian-border">
                <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian">
                    <div class="font-mono text-xs uppercase text-coco-500">Total Invested</div>
                    <div class="font-mono text-2xl font-bold mt-1 tabular-nums" x-text="'₹' + invested().toLocaleString('en-IN')"></div>
                </div>
                <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian">
                    <div class="font-mono text-xs uppercase text-coco-500">Est. Wealth Gained</div>
                    <div class="font-mono text-2xl font-bold text-sage mt-1 tabular-nums" x-text="'₹' + wealthGain().toLocaleString('en-IN')"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function sipStudio() {
    return {
        monthly: 10000,
        rate: 12,
        years: 10,
        logged: false,
        invested() { return (Number(this.monthly) || 0) * (Number(this.years) || 1) * 12; },
        futureValue() {
            const p = Number(this.monthly) || 0;
            const i = (Number(this.rate) || 0) / 12 / 100;
            const n = (Number(this.years) || 1) * 12;
            if (i === 0) return Math.round(p * n);
            return Math.round(p * ((Math.pow(1 + i, n) - 1) / i) * (1 + i));
        },
        wealthGain() { return Math.max(0, this.futureValue() - this.invested()); },
        logOnce() {
            if (this.logged) return;
            this.logged = true;
            fetch('{{ route("tools.calc.log") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ slug: 'calc-sip', type: 'sip' })
            }).catch(() => {});
        }
    };
}
</script>
@endpush
@endsection
