@extends('layouts.app')

@section('title', 'Password & Hash Studio — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="passwordStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Security Utility</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Password &amp; Hash Studio</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Cryptographic Password Generator -->
        <div class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl">Strong Password Generator</h2>
            <div class="p-4 rounded-xl bg-obsidian text-alabaster font-mono text-sm break-all flex items-center justify-between gap-3">
                <span x-text="password"></span>
                <button @click="copyPwd" type="button" class="text-xs text-coco-300 underline shrink-0" x-text="copied ? 'Copied' : 'Copy'"></button>
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Length: <span x-text="length"></span></label>
                <input type="range" min="8" max="64" x-model="length" @input="generatePwd" class="w-full accent-coco-600">
            </div>
            <button @click="generatePwd" type="button" class="studio-btn-primary w-full">Regenerate Password</button>
        </div>

        <!-- Server-Side Hash Generator -->
        <div class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl">Hash Generator (SHA-256 / Bcrypt)</h2>
            <form @submit.prevent="hashInput" class="flex gap-2">
                <input x-model="hashText" type="text" placeholder="Enter string to hash..." required class="studio-input font-mono text-xs">
                <button type="submit" class="studio-btn-primary shrink-0">Hash</button>
            </form>
            <template x-if="hashes">
                <div class="space-y-2 font-mono text-[11px]">
                    <template x-for="(val, algo) in hashes" :key="algo">
                        <div class="p-2.5 rounded-lg bg-coco-50 dark:bg-obsidian break-all">
                            <span class="uppercase text-coco-500 font-bold" x-text="algo + ':'"></span>
                            <span x-text="val"></span>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>

@push('scripts')
<script>
function passwordStudio() {
    return {
        length: 20,
        password: '',
        copied: false,
        hashText: '',
        hashes: null,
        init() { this.generatePwd(); },
        generatePwd() {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%^&*-_=+';
            const arr = new Uint32Array(this.length);
            crypto.getRandomValues(arr);
            this.password = Array.from(arr, n => chars[n % chars.length]).join('');
        },
        copyPwd() {
            navigator.clipboard.writeText(this.password);
            this.copied = true;
            setTimeout(() => this.copied = false, 1500);
        },
        async hashInput() {
            const res = await fetch('{{ route("tools.utility.password.hash") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ input: this.hashText })
            });
            const data = await res.json();
            if (data.ok) this.hashes = data.hashes;
        }
    };
}
</script>
@endpush
@endsection
