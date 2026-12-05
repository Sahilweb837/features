@extends('layouts.app')

@section('title', 'Digital Alarm & Clock Studio — ToolsWallet')
@section('breadcrumb', 'Typing & Productivity › Digital Alarm')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10" x-data="digitalAlarmStudio()">
    <div class="mb-8">
        <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Typing &amp; Productivity</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Digital Alarm &amp; Clock</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Precision digital clock with custom alarms, snooze, and built-in Web Audio chime alerts.</p>
    </div>

    <!-- Big Digital Clock Display -->
    <div class="studio-card p-8 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="font-mono text-xs uppercase tracking-widest text-coco-500" x-text="dateString"></div>
            <div class="font-mono text-5xl sm:text-7xl font-bold tracking-tight text-obsidian dark:text-alabaster mt-2 tabular-nums" x-text="timeString"></div>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" @click="is24h = !is24h; tick()" class="studio-btn-secondary text-xs" x-text="is24h ? '24-Hour' : '12-Hour'"></button>
            <button type="button" @click="playChime()" class="studio-btn-secondary text-xs">Test Sound</button>
        </div>
    </div>

    <!-- Ringing Banner -->
    <template x-if="ringingAlarm">
        <div class="studio-card p-6 mb-6 border-terracotta bg-terracotta/10 flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="font-mono text-xs uppercase text-terracotta font-bold">Alarm Ringing</div>
                <div class="font-serif text-2xl mt-0.5" x-text="ringingAlarm.label + ' (' + ringingAlarm.time + ')'"></div>
            </div>
            <div class="flex gap-2">
                <button type="button" @click="snooze()" class="studio-btn-secondary text-xs">Snooze 5m</button>
                <button type="button" @click="stopAlarm()" class="studio-btn-primary text-xs">Dismiss</button>
            </div>
        </div>
    </template>

    <!-- Add Alarm -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="studio-card p-6 lg:col-span-5 space-y-4">
            <h2 class="font-serif text-2xl">Set New Alarm</h2>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Alarm Time</label>
                <input x-model="newTime" type="time" class="studio-input font-mono text-lg">
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Label</label>
                <input x-model="newLabel" type="text" placeholder="Standup, Focus Break, Study..." class="studio-input text-sm">
            </div>
            <button type="button" @click="addAlarm()" class="studio-btn-primary w-full text-xs">Add Alarm</button>
        </div>

        <div class="studio-card p-6 lg:col-span-7">
            <h2 class="font-serif text-2xl mb-4">Scheduled Alarms</h2>
            <template x-if="alarms.length === 0">
                <p class="text-sm text-coco-500">No alarms scheduled yet. Add one on the left.</p>
            </template>
            <div class="space-y-3">
                <template x-for="(alarm, idx) in alarms" :key="alarm.id">
                    <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border flex items-center justify-between gap-4">
                        <div>
                            <div class="font-mono text-2xl font-bold tabular-nums" x-text="alarm.time"></div>
                            <div class="text-xs text-coco-500" x-text="alarm.label"></div>
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="toggleAlarm(idx)" :class="alarm.active ? 'bg-sage text-alabaster-pure' : 'bg-coco-200 text-coco-700'" class="px-3 py-1 rounded-lg font-mono text-xs transition" x-text="alarm.active ? 'ON' : 'OFF'"></button>
                            <button type="button" @click="removeAlarm(idx)" class="font-mono text-xs text-terracotta hover:underline">Delete</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function digitalAlarmStudio() {
    return {
        timeString: '',
        dateString: '',
        is24h: false,
        newTime: '07:00',
        newLabel: 'Morning Focus',
        alarms: JSON.parse(localStorage.getItem('tw_alarms') || '[]'),
        ringingAlarm: null,
        ringInterval: null,
        lastFiredMinute: '',
        init() {
            this.tick();
            setInterval(() => this.tick(), 1000);
        },
        tick() {
            const now = new Date();
            this.dateString = now.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            this.timeString = now.toLocaleTimeString('en-US', { hour12: !this.is24h, hour: '2-digit', minute: '2-digit', second: '2-digit' });

            const hhmm = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
            if (now.getSeconds() === 0 && this.lastFiredMinute !== hhmm) {
                const match = this.alarms.find(a => a.active && a.time === hhmm);
                if (match) {
                    this.lastFiredMinute = hhmm;
                    this.triggerAlarm(match);
                }
            }
        },
        addAlarm() {
            if (!this.newTime) return;
            this.alarms.push({ id: Date.now(), time: this.newTime, label: this.newLabel || 'Alarm', active: true });
            this.persist();
        },
        toggleAlarm(idx) { this.alarms[idx].active = !this.alarms[idx].active; this.persist(); },
        removeAlarm(idx) { this.alarms.splice(idx, 1); this.persist(); },
        persist() { localStorage.setItem('tw_alarms', JSON.stringify(this.alarms)); },
        triggerAlarm(alarm) {
            this.ringingAlarm = alarm;
            this.playChime();
            clearInterval(this.ringInterval);
            this.ringInterval = setInterval(() => this.playChime(), 2200);
        },
        stopAlarm() {
            clearInterval(this.ringInterval);
            this.ringingAlarm = null;
        },
        snooze() {
            const d = new Date(Date.now() + 5 * 60000);
            const t = String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
            this.alarms.push({ id: Date.now(), time: t, label: (this.ringingAlarm?.label || 'Alarm') + ' (Snoozed)', active: true });
            this.persist();
            this.stopAlarm();
        },
        playChime() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                [523.25, 659.25, 783.99].forEach((freq, i) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.value = freq;
                    gain.gain.setValueAtTime(0.15, ctx.currentTime + i * 0.14);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + i * 0.14 + 0.5);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + i * 0.14);
                    osc.stop(ctx.currentTime + i * 0.14 + 0.55);
                });
            } catch (e) {}
        }
    };
}
</script>
@endpush
@endsection
