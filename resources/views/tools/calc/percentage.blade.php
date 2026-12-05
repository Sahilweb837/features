@extends('layouts.app')

@section('title', 'Percentage Calculator — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="percentageStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Calculator Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Percentage Calculator</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Solve percentage of a number, ratio percentages, and percentage increase or decrease.</p>
    </div>

    <div class="space-y-5">
        <div class="studio-card p-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
            <div class="md:col-span-3 flex flex-wrap items-center gap-3 text-sm">
                <span>What is</span>
                <input x-model.number="a1" @input="logOnce()" type="number" class="studio-input !w-28 font-mono">
                <span>% of</span>
                <input x-model.number="b1" @input="logOnce()" type="number" class="studio-input !w-36 font-mono">
                <span>?</span>
            </div>
            <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian text-right">
                <div class="font-mono text-[11px] uppercase text-coco-500">Result</div>
                <div class="font-mono text-2xl font-bold tabular-nums" x-text="((a1 / 100) * b1).toFixed(2)"></div>
            </div>
        </div>

        <div class="studio-card p-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
            <div class="md:col-span-3 flex flex-wrap items-center gap-3 text-sm">
                <input x-model.number="a2" type="number" class="studio-input !w-32 font-mono">
                <span>is what % of</span>
                <input x-model.number="b2" type="number" class="studio-input !w-32 font-mono">
                <span>?</span>
            </div>
            <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian text-right">
                <div class="font-mono text-[11px] uppercase text-coco-500">Result</div>
                <div class="font-mono text-2xl font-bold tabular-nums" x-text="(b2 ? (a2 / b2) * 100 : 0).toFixed(2) + '%'"></div>
            </div>
        </div>

        <div class="studio-card p-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
            <div class="md:col-span-3 flex flex-wrap items-center gap-3 text-sm">
                <span>% change from</span>
                <input x-model.number="a3" type="number" class="studio-input !w-32 font-mono">
                <span>to</span>
                <input x-model.number="b3" type="number" class="studio-input !w-32 font-mono">
            </div>
            <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian text-right">
                <div class="font-mono text-[11px] uppercase text-coco-500">Change</div>
                <div class="font-mono text-2xl font-bold tabular-nums" :class="(b3 - a3) >= 0 ? 'text-sage' : 'text-terracotta'"
                     x-text="(a3 ? (((b3 - a3) / Math.abs(a3)) * 100).toFixed(2) : '0.00') + '%'"></div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function percentageStudio() {
    return {
        a1: 18, b1: 2500,
        a2: 45, b2: 180,
        a3: 1200, b3: 1500,
        logged: false,
        logOnce() {
            if (this.logged) return;
            this.logged = true;
            fetch('{{ route("tools.calc.log") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ slug: 'calc-percentage', type: 'percentage' })
            }).catch(() => {});
        }
    };
}
</script>
@endpush
@endsection
