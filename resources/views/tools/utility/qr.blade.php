@extends('layouts.app')

@section('title', 'QR Code Studio — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="qrStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Utility Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">QR Code Studio</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Generate crisp QR codes using the ToolsWallet blue, orange, or classic monochrome palettes.</p>
    </div>

    <div class="studio-card p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">URL or Text</label>
                <textarea x-model="text" @input="render" rows="3" class="studio-input font-mono text-sm" placeholder="https://toolswallet.local"></textarea>
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Palette</label>
                <div class="flex gap-2">
                    <button type="button" @click="fg='#3E2C23'; bg='#F5E9D8'; render()" class="studio-btn-secondary !py-1.5 text-xs">Brown</button>
                    <button type="button" @click="fg='#217EAA'; bg='#FFF9F1'; render()" class="studio-btn-secondary !py-1.5 text-xs">Blue</button>
                    <button type="button" @click="fg='#B44D1B'; bg='#F5E9D8'; render()" class="studio-btn-secondary !py-1.5 text-xs">Orange</button>
                </div>
            </div>
            <button type="button" @click="downloadPng" class="studio-btn-primary w-full">Download PNG</button>
        </div>

        <div class="flex flex-col items-center justify-center p-6 rounded-2xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border">
            <canvas x-ref="canvas" class="rounded-xl shadow-sm"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script type="module">
import QRCode from 'qrcode';
window.QRCodeLib = QRCode;
</script>
<script>
function qrStudio() {
    return {
        text: 'https://toolswallet.local',
        fg: '#217EAA',
        bg: '#FFF9F1',
        init() {
            setTimeout(() => this.render(), 100);
        },
        render() {
            if (!window.QRCodeLib || !this.$refs.canvas) return;
            window.QRCodeLib.toCanvas(this.$refs.canvas, this.text || ' ', {
                width: 240,
                margin: 2,
                color: { dark: this.fg, light: this.bg }
            });
        },
        downloadPng() {
            const a = document.createElement('a');
            a.download = 'toolswallet-qr.png';
            a.href = this.$refs.canvas.toDataURL('image/png');
            a.click();
        }
    };
}
</script>
@endpush
@endsection
