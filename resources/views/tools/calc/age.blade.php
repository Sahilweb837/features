@extends('layouts.app')

@section('title', 'Age Calculator — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="ageCalculator()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Calculators</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Exact Age Calculator</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Calculate exact age in years, months, days, total hours lived, and days until your next birthday.</p>
    </div>

    <div class="studio-card p-6 sm:p-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Date of Birth</label>
                <input type="date" x-model="dob" @change="calculate" class="studio-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Age at Date</label>
                <input type="date" x-model="targetDate" @change="calculate" class="studio-input font-mono">
            </div>
        </div>

        <template x-if="result">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <div class="p-5 rounded-xl bg-obsidian text-alabaster-pure dark:bg-coco-300 dark:text-obsidian sm:col-span-3 flex flex-wrap items-baseline justify-between gap-4">
                    <div>
                        <div class="font-mono text-xs uppercase opacity-75">Exact Age</div>
                        <div class="font-serif text-4xl sm:text-5xl mt-1 tabular-nums">
                            <span x-text="result.years"></span>y <span x-text="result.months"></span>m <span x-text="result.days"></span>d
                        </div>
                    </div>
                    <div class="font-mono text-xs opacity-85">
                        Next birthday in <strong x-text="result.nextBirthdayDays"></strong> days
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border">
                    <span class="font-mono text-[11px] uppercase text-coco-500">Total Months</span>
                    <div class="font-mono text-2xl font-bold mt-1 tabular-nums" x-text="result.totalMonths.toLocaleString()"></div>
                </div>
                <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border">
                    <span class="font-mono text-[11px] uppercase text-coco-500">Total Days</span>
                    <div class="font-mono text-2xl font-bold mt-1 tabular-nums" x-text="result.totalDays.toLocaleString()"></div>
                </div>
                <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border">
                    <span class="font-mono text-[11px] uppercase text-coco-500">Total Hours</span>
                    <div class="font-mono text-2xl font-bold mt-1 tabular-nums" x-text="result.totalHours.toLocaleString()"></div>
                </div>
            </div>
        </template>
    </div>
</div>

@push('scripts')
<script>
function ageCalculator() {
    const today = new Date().toISOString().split('T')[0];
    return {
        dob: '2000-01-15',
        targetDate: today,
        result: null,
        init() {
            this.calculate(false);
        },
        calculate(log = true) {
            if (!this.dob || !this.targetDate) return;
            const birth = new Date(this.dob);
            const target = new Date(this.targetDate);
            if (birth > target) return;

            let years = target.getFullYear() - birth.getFullYear();
            let months = target.getMonth() - birth.getMonth();
            let days = target.getDate() - birth.getDate();

            if (days < 0) {
                months--;
                const prevMonth = new Date(target.getFullYear(), target.getMonth(), 0);
                days += prevMonth.getDate();
            }
            if (months < 0) {
                years--;
                months += 12;
            }

            const totalDays = Math.floor((target - birth) / (1000 * 60 * 60 * 24));
            const nextBday = new Date(target.getFullYear(), birth.getMonth(), birth.getDate());
            if (nextBday < target) nextBday.setFullYear(target.getFullYear() + 1);
            const nextBirthdayDays = Math.ceil((nextBday - target) / (1000 * 60 * 60 * 24));

            this.result = {
                years,
                months,
                days,
                totalMonths: years * 12 + months,
                totalDays,
                totalHours: totalDays * 24,
                nextBirthdayDays
            };

            if (log) {
                fetch('{{ route("tools.calc.log") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ slug: 'calc-age', type: 'age' })
                }).catch(() => {});
            }
        }
    };
}
</script>
@endpush
@endsection
