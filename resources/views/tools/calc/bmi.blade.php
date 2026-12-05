@extends('layouts.app')

@section('title', 'BMI & BMR Health Calculator — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="bmiStudio()">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Calculator Studio</span>
            <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">BMI &amp; BMR Health Calculator</h1>
            <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Assess Body Mass Index, healthy weight range, and Basal Metabolic Rate calories.</p>
        </div>
        <a href="{{ route('tools.calc.suite') }}" class="studio-btn-secondary text-xs">All Calculators &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="studio-card p-6 space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Weight (kg)</label>
                    <input x-model.number="weight" @input="logOnce()" type="number" min="20" max="300" step="0.5" class="studio-input font-mono">
                </div>
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Height (cm)</label>
                    <input x-model.number="height" @input="logOnce()" type="number" min="100" max="250" step="0.5" class="studio-input font-mono">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Age (years)</label>
                    <input x-model.number="age" type="number" min="10" max="100" class="studio-input font-mono">
                </div>
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Gender</label>
                    <select x-model="gender" class="studio-input">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="studio-card p-6 flex flex-col justify-between">
            <div>
                <span class="font-mono text-xs uppercase text-coco-500">Body Mass Index</span>
                <div class="flex items-baseline gap-3 mt-1">
                    <span class="font-serif text-6xl tabular-nums" x-text="bmi()"></span>
                    <span class="font-mono text-xs uppercase px-2.5 py-1 rounded-md bg-coco-100 dark:bg-obsidian text-coco-700 dark:text-coco-300" x-text="category()"></span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mt-6 pt-5 border-t border-coco-100 dark:border-obsidian-border">
                <div>
                    <div class="font-mono text-[11px] uppercase text-coco-500">Healthy Weight</div>
                    <div class="font-mono text-sm font-bold mt-1" x-text="healthyRange()"></div>
                </div>
                <div>
                    <div class="font-mono text-[11px] uppercase text-coco-500">Daily BMR</div>
                    <div class="font-mono text-sm font-bold mt-1" x-text="bmr() + ' kcal/day'"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function bmiStudio() {
    return {
        weight: 70,
        height: 175,
        age: 26,
        gender: 'male',
        logged: false,
        bmi() {
            const h = (Number(this.height) || 1) / 100;
            return ((Number(this.weight) || 0) / (h * h)).toFixed(1);
        },
        category() {
            const v = parseFloat(this.bmi());
            if (v < 18.5) return 'Underweight';
            if (v < 25) return 'Normal';
            if (v < 30) return 'Overweight';
            return 'Obese';
        },
        healthyRange() {
            const h = (Number(this.height) || 1) / 100;
            return Math.round(18.5 * h * h) + ' – ' + Math.round(24.9 * h * h) + ' kg';
        },
        bmr() {
            const base = (10 * (Number(this.weight) || 0)) + (6.25 * (Number(this.height) || 0)) - (5 * (Number(this.age) || 25));
            return Math.round(this.gender === 'male' ? base + 5 : base - 161);
        },
        logOnce() {
            if (this.logged) return;
            this.logged = true;
            fetch('{{ route("tools.calc.log") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ slug: 'calc-bmi', type: 'bmi' })
            }).catch(() => {});
        }
    };
}
</script>
@endpush
@endsection
