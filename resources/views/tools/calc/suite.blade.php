@extends('layouts.app')

@section('title', 'All-in-One Calculators — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="calcSuite()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Financial &amp; Utility Math</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">All-in-One Calculator Suite</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Instant, precision calculations for EMI/Loans, GST/Tax, SIP Compound Growth, Percentage, BMI Health, and Unit Conversion.</p>
    </div>

    <!-- Tabs -->
    <div class="flex flex-wrap gap-2 mb-6">
        <template x-for="t in tabs" :key="t.id">
            <button @click="tab = t.id" type="button"
                    :class="tab === t.id ? 'bg-obsidian text-alabaster-pure dark:bg-coco-300 dark:text-obsidian border-transparent' : 'bg-alabaster-pure dark:bg-obsidian-soft border-coco-200 dark:border-obsidian-border'"
                    class="px-4 py-2 rounded-xl text-xs font-semibold border transition" x-text="t.label"></button>
        </template>
    </div>

    <!-- EMI Calculator -->
    <div x-show="tab === 'emi'" class="studio-card p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Loan Principal (₹ / $)</label>
                <input type="number" x-model.number="emi.principal" class="studio-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Annual Interest Rate (%)</label>
                <input type="number" step="0.1" x-model.number="emi.rate" class="studio-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Tenure (Years)</label>
                <input type="number" x-model.number="emi.years" class="studio-input font-mono">
            </div>
        </div>
        <div class="p-6 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col justify-center space-y-4">
            <div>
                <span class="font-mono text-xs uppercase text-coco-500">Monthly EMI</span>
                <div class="font-serif text-5xl text-obsidian dark:text-alabaster tabular-nums mt-1" x-text="emiResult.monthly.toLocaleString()"></div>
            </div>
            <div class="grid grid-cols-2 gap-4 pt-3 border-t border-coco-200 dark:border-obsidian-border font-mono text-xs">
                <div>Total Interest<br><strong class="text-sm text-terracotta" x-text="emiResult.interest.toLocaleString()"></strong></div>
                <div>Total Payment<br><strong class="text-sm" x-text="emiResult.total.toLocaleString()"></strong></div>
            </div>
        </div>
    </div>

    <!-- GST Calculator -->
    <div x-show="tab === 'gst'" class="studio-card p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Amount</label>
                <input type="number" x-model.number="gst.amount" class="studio-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">GST Rate (%)</label>
                <select x-model.number="gst.rate" class="studio-input font-mono">
                    <option value="5">5%</option>
                    <option value="12">12%</option>
                    <option value="18">18%</option>
                    <option value="28">28%</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Mode</label>
                <select x-model="gst.mode" class="studio-input">
                    <option value="exclusive">Add GST (Exclusive)</option>
                    <option value="inclusive">Remove GST (Inclusive)</option>
                </select>
            </div>
        </div>
        <div class="p-6 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col justify-center space-y-3 font-mono">
            <div class="flex justify-between text-sm"><span>Base Amount</span><strong x-text="gstResult.base.toFixed(2)"></strong></div>
            <div class="flex justify-between text-sm"><span>GST (<span x-text="gst.rate"></span>%)</span><strong class="text-coco-600 dark:text-coco-300" x-text="gstResult.tax.toFixed(2)"></strong></div>
            <div class="flex justify-between text-lg pt-3 border-t border-coco-200 dark:border-obsidian-border"><span>Net Total</span><strong class="text-sage" x-text="gstResult.total.toFixed(2)"></strong></div>
        </div>
    </div>

    <!-- SIP Calculator -->
    <div x-show="tab === 'sip'" class="studio-card p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Monthly Investment</label>
                <input type="number" x-model.number="sip.monthly" class="studio-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Expected Annual Return (%)</label>
                <input type="number" step="0.5" x-model.number="sip.rate" class="studio-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Time Period (Years)</label>
                <input type="number" x-model.number="sip.years" class="studio-input font-mono">
            </div>
        </div>
        <div class="p-6 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col justify-center space-y-3 font-mono">
            <span class="text-xs uppercase text-coco-500">Projected Corpus</span>
            <div class="font-serif text-5xl text-sage tabular-nums" x-text="sipResult.total.toLocaleString()"></div>
            <div class="flex justify-between text-xs pt-3 border-t border-coco-200 dark:border-obsidian-border">
                <span>Invested: <strong x-text="sipResult.invested.toLocaleString()"></strong></span>
                <span>Est. Returns: <strong class="text-coco-600 dark:text-coco-300" x-text="sipResult.gain.toLocaleString()"></strong></span>
            </div>
        </div>
    </div>

    <!-- BMI Calculator -->
    <div x-show="tab === 'bmi'" class="studio-card p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Weight (kg)</label>
                <input type="number" step="0.1" x-model.number="bmi.weight" class="studio-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Height (cm)</label>
                <input type="number" step="0.5" x-model.number="bmi.height" class="studio-input font-mono">
            </div>
        </div>
        <div class="p-6 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col justify-center">
            <span class="font-mono text-xs uppercase text-coco-500">Body Mass Index</span>
            <div class="font-serif text-5xl mt-1 tabular-nums" x-text="bmiResult.value"></div>
            <div class="mt-2 font-mono text-sm font-semibold text-coco-600 dark:text-coco-300" x-text="bmiResult.category"></div>
        </div>
    </div>

    <!-- Percentage & Unit Converter -->
    <div x-show="tab === 'percent'" class="studio-card p-6 sm:p-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">What is (%)?</label>
                <input type="number" x-model.number="pct.x" class="studio-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Of Value</label>
                <input type="number" x-model.number="pct.y" class="studio-input font-mono">
            </div>
            <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian font-mono text-lg font-bold text-center">
                = <span x-text="((pct.x / 100) * pct.y).toFixed(2)"></span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function calcSuite() {
    return {
        tab: 'emi',
        tabs: [
            { id: 'emi', label: 'EMI & Loan' },
            { id: 'gst', label: 'GST / Tax' },
            { id: 'sip', label: 'SIP Compound' },
            { id: 'bmi', label: 'BMI Health' },
            { id: 'percent', label: 'Percentage' }
        ],
        emi: { principal: 500000, rate: 8.5, years: 5 },
        gst: { amount: 1000, rate: 18, mode: 'exclusive' },
        sip: { monthly: 5000, rate: 12, years: 10 },
        bmi: { weight: 70, height: 175 },
        pct: { x: 18, y: 2500 },

        get emiResult() {
            const p = this.emi.principal || 0;
            const r = (this.emi.rate || 0) / 12 / 100;
            const n = (this.emi.years || 1) * 12;
            if (r === 0) return { monthly: Math.round(p / n), total: p, interest: 0 };
            const m = (p * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
            const total = Math.round(m * n);
            return { monthly: Math.round(m), total, interest: Math.max(0, total - p) };
        },
        get gstResult() {
            const a = this.gst.amount || 0;
            const r = this.gst.rate || 0;
            if (this.gst.mode === 'exclusive') {
                const tax = a * (r / 100);
                return { base: a, tax, total: a + tax };
            }
            const base = a / (1 + r / 100);
            return { base, tax: a - base, total: a };
        },
        get sipResult() {
            const m = this.sip.monthly || 0;
            const i = (this.sip.rate || 0) / 12 / 100;
            const n = (this.sip.years || 1) * 12;
            const invested = m * n;
            const total = i === 0 ? invested : Math.round(m * ((Math.pow(1 + i, n) - 1) / i) * (1 + i));
            return { invested, total, gain: Math.max(0, total - invested) };
        },
        get bmiResult() {
            const h = (this.bmi.height || 1) / 100;
            const val = (this.bmi.weight || 0) / (h * h);
            const v = val.toFixed(1);
            let cat = 'Normal weight';
            if (val < 18.5) cat = 'Underweight';
            else if (val >= 25 && val < 30) cat = 'Overweight';
            else if (val >= 30) cat = 'Obese';
            return { value: v, category: cat };
        }
    };
}
</script>
@endpush
@endsection
