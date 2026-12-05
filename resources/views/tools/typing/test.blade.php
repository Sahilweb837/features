@extends('layouts.app')

@section('title', $title . ' — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="typingStudio()">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Typing Studio &middot; {{ strtoupper($language) }}</span>
            <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">{{ $title }}</h1>
            <p class="text-sm text-coco-600 dark:text-coco-300 mt-1">{{ $subtitle }}</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('tools.typing.english') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold border {{ $language === 'en' ? 'bg-obsidian text-alabaster-pure dark:bg-coco-300 dark:text-obsidian border-transparent' : 'border-coco-200 dark:border-obsidian-border' }}">English</a>
            <a href="{{ route('tools.typing.hindi') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold border {{ $language === 'hi' ? 'bg-obsidian text-alabaster-pure dark:bg-coco-300 dark:text-obsidian border-transparent' : 'border-coco-200 dark:border-obsidian-border' }}">हिन्दी (Hindi)</a>
        </div>
    </div>

    <!-- Live Metrics Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="studio-card p-4">
            <span class="font-mono text-[11px] uppercase text-coco-500">Time Left</span>
            <div class="font-mono text-3xl font-bold tabular-nums mt-1" x-text="timeLeft + 's'"></div>
        </div>
        <div class="studio-card p-4">
            <span class="font-mono text-[11px] uppercase text-coco-500">Net WPM</span>
            <div class="font-mono text-3xl font-bold text-coco-600 dark:text-coco-300 tabular-nums mt-1" x-text="wpm"></div>
        </div>
        <div class="studio-card p-4">
            <span class="font-mono text-[11px] uppercase text-coco-500">Accuracy</span>
            <div class="font-mono text-3xl font-bold text-sage tabular-nums mt-1" x-text="accuracy + '%'"></div>
        </div>
        <div class="studio-card p-4 flex flex-col justify-between">
            <span class="font-mono text-[11px] uppercase text-coco-500">Duration</span>
            <div class="flex gap-1.5 mt-1">
                <template x-for="sec in [30, 60, 120]" :key="sec">
                    <button @click="setDuration(sec)" type="button"
                            :class="duration === sec ? 'bg-obsidian text-alabaster-pure dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-100 dark:bg-obsidian-elevated'"
                            class="px-2.5 py-1 rounded-lg font-mono text-xs font-semibold transition" x-text="sec + 's'"></button>
                </template>
            </div>
        </div>
    </div>

    <!-- Typing Canvas -->
    <div class="studio-card p-6 sm:p-8 mb-8 space-y-5">
        <div class="p-5 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border text-lg sm:text-xl leading-relaxed tracking-wide select-none {{ $language === 'hi' ? 'font-sans' : 'font-mono' }}">
            <template x-for="(char, idx) in targetChars" :key="idx">
                <span :class="{
                    'text-sage': idx < typedChars.length && typedChars[idx] === char,
                    'text-terracotta bg-terracotta/15 rounded': idx < typedChars.length && typedChars[idx] !== char,
                    'underline decoration-2 decoration-coco-600 dark:decoration-coco-300 text-obsidian dark:text-alabaster': idx === typedChars.length,
                    'text-coco-400 dark:text-coco-400/60': idx > typedChars.length
                }" x-text="char"></span>
            </template>
        </div>

        <textarea x-model="typed"
                  @input="onType"
                  :disabled="finished"
                  rows="3"
                  placeholder="{{ $language === 'hi' ? 'यहाँ हिन्दी (Unicode / Phonetic) में टाइप करना शुरू करें...' : 'Start typing the passage above to begin the timer...' }}"
                  class="studio-input text-base {{ $language === 'hi' ? 'font-sans' : 'font-mono' }}"></textarea>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button @click="resetTest" type="button" class="studio-btn-secondary">New Passage / Reset</button>
                <span x-show="savedMessage" x-text="savedMessage" class="text-xs font-mono text-sage"></span>
            </div>

            @guest
                <div class="flex items-center gap-2">
                    <input x-model="guestName" type="text" placeholder="Your name for leaderboard" class="studio-input !w-48 !py-1.5 text-xs">
                </div>
            @endguest
        </div>
    </div>

    <!-- SQL Leaderboard -->
    <div class="studio-card p-6">
        <h2 class="font-serif text-2xl mb-4">{{ $language === 'hi' ? 'Hindi' : 'English' }} Speed Leaderboard</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left font-mono text-xs uppercase text-coco-500 border-b border-coco-200 dark:border-obsidian-border">
                        <th class="py-2">#</th>
                        <th class="py-2">Typist</th>
                        <th class="py-2">Mode</th>
                        <th class="py-2">WPM</th>
                        <th class="py-2">Accuracy</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border font-mono text-xs">
                    <template x-for="(row, index) in leaderboard" :key="row.id">
                        <tr>
                            <td class="py-2.5 text-coco-500" x-text="index + 1"></td>
                            <td class="py-2.5 font-sans font-medium text-sm" x-text="row.user ? row.user.name : (row.guest_name || 'Guest')"></td>
                            <td class="py-2.5" x-text="row.mode"></td>
                            <td class="py-2.5 font-bold text-coco-600 dark:text-coco-300" x-text="row.wpm + ' WPM'"></td>
                            <td class="py-2.5 text-sage" x-text="row.accuracy + '%'"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function typingStudio() {
    const passages = @json($passages);
    return {
        passages,
        language: '{{ $language }}',
        passageIndex: 0,
        duration: 60,
        timeLeft: 60,
        started: false,
        finished: false,
        timer: null,
        typed: '',
        wpm: 0,
        rawWpm: 0,
        accuracy: 100,
        errors: 0,
        guestName: '',
        savedMessage: '',
        leaderboard: @json($leaderboard),

        get targetText() {
            return this.passages[this.passageIndex];
        },
        get targetChars() {
            return Array.from(this.targetText);
        },
        get typedChars() {
            return Array.from(this.typed);
        },

        setDuration(sec) {
            this.duration = sec;
            this.resetTest();
        },

        onType() {
            if (!this.started && this.typed.length > 0) {
                this.started = true;
                this.timer = setInterval(() => {
                    this.timeLeft--;
                    this.computeStats();
                    if (this.timeLeft <= 0) {
                        this.finishTest();
                    }
                }, 1000);
            }
            this.computeStats();
            if (this.typedChars.length >= this.targetChars.length && !this.finished) {
                this.finishTest();
            }
        },

        computeStats() {
            const elapsedSec = Math.max(1, this.duration - this.timeLeft);
            const minutes = elapsedSec / 60;
            let correct = 0;
            let errs = 0;
            this.typedChars.forEach((ch, i) => {
                if (ch === this.targetChars[i]) correct++;
                else errs++;
            });
            this.errors = errs;
            const total = this.typedChars.length;
            this.rawWpm = Math.round((total / 5) / minutes);
            this.wpm = Math.max(0, Math.round((correct / 5) / minutes));
            this.accuracy = total > 0 ? Math.round((correct / total) * 1000) / 10 : 100;
        },

        async finishTest() {
            clearInterval(this.timer);
            this.finished = true;
            this.computeStats();
            const elapsed = Math.max(5, this.duration - this.timeLeft);

            try {
                const res = await fetch('{{ route("tools.typing.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        language: this.language,
                        mode: this.duration + 's',
                        wpm: this.wpm,
                        raw_wpm: this.rawWpm,
                        accuracy: this.accuracy,
                        duration_sec: elapsed,
                        errors_count: this.errors,
                        guest_name: this.guestName || 'Guest'
                    })
                });
                const data = await res.json();
                if (data.ok) {
                    this.leaderboard = data.leaderboard;
                    this.savedMessage = 'Result saved to SQL leaderboard!';
                }
            } catch (e) {}
        },

        resetTest() {
            clearInterval(this.timer);
            this.passageIndex = (this.passageIndex + 1) % this.passages.length;
            this.timeLeft = this.duration;
            this.started = false;
            this.finished = false;
            this.typed = '';
            this.wpm = 0;
            this.rawWpm = 0;
            this.accuracy = 100;
            this.errors = 0;
            this.savedMessage = '';
        }
    };
}
</script>
@endpush
@endsection
