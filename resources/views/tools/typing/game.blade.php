@extends('layouts.app')

@section('title', 'Typing Speed Arcade Game (EN & HI) — ToolsWallet')
@section('breadcrumb', 'Typing & Productivity › Typing Speed Game')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10" x-data="typingGameStudio()">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Typing &amp; Productivity</span>
            <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Typing Speed Arcade</h1>
            <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Sprint through English or Hindi (<span class="font-sans">हिन्दी</span>) word waves, build combo multipliers, and save your WPM to the SQL leaderboard.</p>
        </div>
        <div class="flex gap-2">
            <button type="button" @click="setLang('en')" :class="lang === 'en' ? 'studio-btn-primary' : 'studio-btn-secondary'" class="text-xs">English</button>
            <button type="button" @click="setLang('hi')" :class="lang === 'hi' ? 'studio-btn-primary' : 'studio-btn-secondary'" class="text-xs">हिन्दी (Hindi)</button>
        </div>
    </div>

    <!-- Live HUD -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="studio-card p-5">
            <div class="font-mono text-[11px] uppercase text-coco-500">Time Left</div>
            <div class="font-mono text-3xl font-bold mt-1 tabular-nums" x-text="timeLeft + 's'"></div>
        </div>
        <div class="studio-card p-5">
            <div class="font-mono text-[11px] uppercase text-coco-500">Score</div>
            <div class="font-mono text-3xl font-bold text-coco-600 dark:text-coco-300 mt-1 tabular-nums" x-text="score"></div>
        </div>
        <div class="studio-card p-5">
            <div class="font-mono text-[11px] uppercase text-coco-500">Combo / Streak</div>
            <div class="font-mono text-3xl font-bold text-sage mt-1 tabular-nums" x-text="streak + ' (x' + multiplier() + ')'"></div>
        </div>
        <div class="studio-card p-5">
            <div class="font-mono text-[11px] uppercase text-coco-500">Live WPM</div>
            <div class="font-mono text-3xl font-bold mt-1 tabular-nums" x-text="wpm()"></div>
        </div>
    </div>

    <!-- Game Arena -->
    <div class="studio-card p-8 text-center space-y-6">
        <div class="flex flex-wrap justify-center gap-2">
            <template x-for="(w, idx) in queue.slice(0, 6)" :key="idx">
                <span :class="idx === 0 ? 'bg-brandblue-dark text-alabaster-pure scale-105 shadow-sm' : 'bg-coco-50 dark:bg-obsidian text-coco-600 dark:text-coco-300 border border-coco-200/70 dark:border-obsidian-border'"
                      class="px-4 py-2 rounded-xl font-mono text-base sm:text-lg transition" x-text="w"></span>
            </template>
        </div>

        <div class="max-w-md mx-auto">
            <input x-ref="wordInput" x-model="typed" @input="checkWord()" :disabled="finished"
                   type="text" autocomplete="off" spellcheck="false"
                   :placeholder="lang === 'hi' ? 'यहाँ शब्द टाइप करें...' : 'Type the highlighted word...'"
                   class="studio-input text-center font-mono text-xl py-3">
        </div>

        <div class="flex items-center justify-center gap-3">
            <button type="button" @click="restart()" class="studio-btn-secondary text-xs">Restart 45s Sprint</button>
            <span x-show="finished" class="font-mono text-xs text-sage" x-text="'Finished! Final WPM: ' + wpm() + ' · Words: ' + wordsCleared"></span>
        </div>
    </div>
</div>

@push('scripts')
<script>
function typingGameStudio() {
    const enWords = ['laravel', 'database', 'tailwind', 'sitemap', 'crawler', 'artisan', 'security', 'compiler', 'keyboard', 'velocity', 'espresso', 'studio', 'protocol', 'endpoint', 'function', 'variable', 'markdown', 'terminal', 'analytics', 'browser', 'network', 'storage', 'optimal', 'minimal'];
    const hiWords = ['नमस्ते', 'भारत', 'विकास', 'सफलता', 'तकनीक', 'कंप्यूटर', 'अभ्यास', 'गति', 'प्रगति', 'समय', 'परिश्रम', 'ज्ञान', 'विश्वास', 'लेखन', 'शब्द', 'पुस्तक', 'सूरज', 'आकाश', 'सपना', 'लक्ष्य'];
    return {
        lang: 'en',
        queue: [],
        typed: '',
        timeLeft: 45,
        started: false,
        finished: false,
        score: 0,
        streak: 0,
        wordsCleared: 0,
        timer: null,
        init() { this.restart(); },
        setLang(l) { this.lang = l; this.restart(); },
        pool() { return this.lang === 'hi' ? hiWords : enWords; },
        nextWord() {
            const p = this.pool();
            return p[Math.floor(Math.random() * p.length)];
        },
        restart() {
            clearInterval(this.timer);
            this.queue = Array.from({ length: 12 }, () => this.nextWord());
            this.typed = '';
            this.timeLeft = 45;
            this.started = false;
            this.finished = false;
            this.score = 0;
            this.streak = 0;
            this.wordsCleared = 0;
            this.$nextTick(() => this.$refs.wordInput?.focus());
        },
        startClock() {
            if (this.started) return;
            this.started = true;
            this.timer = setInterval(() => {
                if (this.timeLeft > 0) this.timeLeft--;
                if (this.timeLeft <= 0) {
                    clearInterval(this.timer);
                    this.finished = true;
                    this.saveScore();
                }
            }, 1000);
        },
        multiplier() { return Math.min(4, 1 + Math.floor(this.streak / 5)); },
        wpm() {
            const elapsed = Math.max(1, 45 - this.timeLeft);
            return Math.round((this.wordsCleared / elapsed) * 60);
        },
        checkWord() {
            if (!this.started && this.typed.length > 0) this.startClock();
            const target = this.queue[0];
            if (this.typed.trim() === target) {
                this.streak++;
                this.wordsCleared++;
                this.score += 10 * this.multiplier();
                this.queue.shift();
                this.queue.push(this.nextWord());
                this.typed = '';
            }
        },
        saveScore() {
            fetch('{{ route("tools.typing.store") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({
                    language: this.lang,
                    mode: 'arcade-45s',
                    wpm: this.wpm(),
                    raw_wpm: this.wpm(),
                    accuracy: 100,
                    duration_sec: 45,
                    errors_count: 0,
                })
            }).catch(() => {});
        }
    };
}
</script>
@endpush
@endsection
