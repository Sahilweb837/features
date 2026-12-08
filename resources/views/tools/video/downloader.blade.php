@extends('layouts.app')

@section('title', 'Video & Audio Downloader Online (MP4 & MP3 · FFmpeg + yt-dlp) | ToolsWallet')
@section('meta_description', '✓ Download permitted videos & audio in MP4 (1080p, 720p, 480p, 360p) or MP3 (192 kbps) via FFmpeg & yt-dlp. SSRF-safe, private temp storage & auto cleanup.')
@section('meta_keywords', 'video and audio downloader, permitted video downloader, mp4 mp3 converter online, yt-dlp ffmpeg studio, 1080p 720p video downloader, toolswallet')
@section('canonical', route('tools.video.downloader'))
@section('breadcrumb', 'Video Studio › Video & Audio Downloader')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10 space-y-8" x-data="videoDownloaderStudio()">
    <!-- Clean Centered SaaS Hero -->
    <section class="studio-card p-6 sm:p-10 text-center space-y-5">
        <div class="flex items-center justify-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-coco-800 text-white dark:bg-coco-300 dark:text-obsidian flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
            </div>
            <span class="font-mono text-xs uppercase tracking-widest text-coco-500">Video &amp; Media Studio</span>
        </div>

        <div class="space-y-2 max-w-2xl mx-auto">
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-obsidian dark:text-alabaster">Video &amp; Audio Downloader</h1>
            <p class="text-sm sm:text-base text-coco-600 dark:text-coco-300">
                Inspect media metadata and download permitted public-domain or authorized URLs into MP4 (1080p, 720p, 480p, 360p) or MP3 (192 kbps) with background FFmpeg &amp; yt-dlp processing.
            </p>
        </div>

        <form @submit.prevent="inspectUrl" class="max-w-3xl mx-auto flex flex-col sm:flex-row gap-3 pt-1">
            <input type="url"
                   x-model="url"
                   required
                   placeholder="Paste a permitted media URL (https://...)"
                   class="studio-input flex-1 text-sm sm:text-base py-4 px-5">
            <button type="submit" :disabled="inspecting" class="studio-btn-primary px-8 py-4 text-sm shrink-0">
                <span x-show="!inspecting">Inspect Media</span>
                <span x-show="inspecting">Inspecting...</span>
            </button>
        </form>

        <div class="flex flex-wrap items-center justify-center gap-3 text-xs text-coco-500">
            <span class="font-mono {{ $ytDlpAvailable ? 'text-sage' : 'text-coco-500' }}">{{ $ytDlpAvailable ? 'yt-dlp Ready' : 'yt-dlp Not Installed' }}</span>
            <span>&middot;</span>
            <span class="font-mono {{ $ffmpegAvailable ? 'text-sage' : 'text-coco-500' }}">{{ $ffmpegAvailable ? 'FFmpeg Ready' : 'FFmpeg Not Installed' }}</span>
            <span>&middot;</span>
            <a href="{{ route('tools.video.youtube') }}" class="underline font-medium">YouTube Tool &#8599;</a>
            <span>&middot;</span>
            <a href="{{ route('tools.video.instagram') }}" class="underline font-medium">Instagram Tool &#8599;</a>
        </div>

        <p x-show="inspectError" x-text="inspectError" class="text-xs font-mono text-terracotta"></p>

        <!-- Inspected Media & Download Options -->
        <template x-if="metadata">
            <div class="text-left p-5 rounded-2xl bg-coco-50/70 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border space-y-4 mt-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-center">
                    <div class="md:col-span-1">
                        <template x-if="metadata.thumbnail">
                            <img :src="metadata.thumbnail" :alt="metadata.title" class="w-full rounded-xl object-cover aspect-video border border-coco-200/70 dark:border-obsidian-border">
                        </template>
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <div class="font-mono text-[11px] uppercase text-coco-500" x-text="metadata.extractor + ' · ' + metadata.channel"></div>
                        <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster" x-text="metadata.title"></h2>
                        <div class="font-mono text-xs text-coco-500">Duration: <strong x-text="metadata.duration_formatted"></strong></div>
                    </div>
                </div>

                <div class="pt-3 border-t border-coco-200/70 dark:border-obsidian-border space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Format</label>
                            <select x-model="outputFormat" class="studio-input text-xs font-mono">
                                <option value="mp4">MP4 Video</option>
                                <option value="mp3">MP3 Audio (192 kbps)</option>
                            </select>
                        </div>
                        <div x-show="outputFormat === 'mp4'">
                            <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Max Quality</label>
                            <select x-model="resolution" class="studio-input text-xs font-mono">
                                <option value="1080p">1080p Full HD</option>
                                <option value="720p">720p HD</option>
                                <option value="480p">480p SD</option>
                                <option value="360p">360p Compact</option>
                                <option value="original">Original Best</option>
                            </select>
                        </div>
                    </div>

                    <label class="flex items-start gap-2.5 text-xs text-coco-600 dark:text-coco-300 cursor-pointer">
                        <input type="checkbox" x-model="authorizedConfirmed" class="mt-0.5 rounded border-coco-300">
                        <span>I confirm that I own this content, or the source explicitly permits downloading under an open license or owner authorization.</span>
                    </label>

                    <button type="button" @click="queueDownload" :disabled="queuing || !authorizedConfirmed" class="studio-btn-primary text-xs">
                        <span x-show="!queuing">Queue Authorized Download</span>
                        <span x-show="queuing">Queuing...</span>
                    </button>
                    <p x-show="queueError" x-text="queueError" class="text-xs font-mono text-terracotta"></p>
                </div>
            </div>
        </template>
    </section>

    <!-- Live Job Progress -->
    <template x-if="activeJob">
        <div class="studio-card p-6 space-y-3">
            <div class="flex items-center justify-between text-xs font-mono">
                <span class="font-semibold" x-text="activeJob.original_filename || 'Media Download Job'"></span>
                <span class="uppercase" :class="activeJob.status === 'completed' ? 'text-sage' : (activeJob.status === 'failed' ? 'text-terracotta' : 'text-coco-500')" x-text="activeJob.status + ' · ' + activeJob.progress + '%'"></span>
            </div>
            <div class="w-full h-2 rounded-full bg-coco-200 dark:bg-obsidian-border overflow-hidden">
                <div class="h-full bg-coco-800 dark:bg-coco-300 transition-all duration-300" :style="'width: ' + activeJob.progress + '%'"></div>
            </div>
            <p x-show="activeJob.error_message" x-text="activeJob.error_message" class="text-xs font-mono text-terracotta"></p>
            <div x-show="activeJob.download_available" class="flex flex-wrap items-center justify-between gap-3 pt-1">
                <div class="flex items-center gap-3">
                    <img x-show="activeJob.thumbnail_url" :src="activeJob.thumbnail_url" alt="Thumbnail" class="w-20 rounded-lg border border-coco-200 dark:border-obsidian-border">
                    <span class="text-xs font-mono text-coco-500">Output size: <strong x-text="activeJob.output_size_kb + ' KB'"></strong></span>
                </div>
                <a :href="activeJob.download_url" class="studio-btn-primary text-xs">Download File</a>
            </div>
        </div>
    </template>

    @if($history->isNotEmpty())
        <div class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Recent Download History</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs font-mono">
                    <thead>
                        <tr class="text-left uppercase text-coco-500 border-b border-coco-200 dark:border-obsidian-border">
                            <th class="py-2">Format</th>
                            <th class="py-2">Quality</th>
                            <th class="py-2">Status</th>
                            <th class="py-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border">
                        @foreach($history as $item)
                            <tr>
                                <td class="py-2.5 uppercase">{{ $item->output_format }}</td>
                                <td class="py-2.5">{{ $item->resolution }}</td>
                                <td class="py-2.5 {{ $item->status === 'completed' ? 'text-sage' : ($item->status === 'failed' ? 'text-terracotta' : 'text-coco-500') }}">{{ $item->status }}</td>
                                <td class="py-2.5 text-right">
                                    @if($item->hasDownloadableFile())
                                        <a href="{{ route('tools.video.download', ['uuid' => $item->uuid]) }}" class="underline">Download</a>
                                    @else
                                        <span class="text-coco-400">{{ $item->created_at?->diffForHumans() }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @include('components.tool-seo-guide')
</div>

@push('scripts')
<script>
function videoDownloaderStudio() {
    return {
        url: '',
        inspecting: false,
        inspectError: '',
        metadata: null,
        outputFormat: 'mp4',
        resolution: '720p',
        authorizedConfirmed: false,
        queuing: false,
        queueError: '',
        activeJob: null,
        pollTimer: null,
        async inspectUrl() {
            this.inspecting = true;
            this.inspectError = '';
            this.metadata = null;
            try {
                const res = await fetch('{{ route("tools.video.downloader.inspect") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ url: this.url })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) this.inspectError = data.message || 'Inspection failed.';
                else this.metadata = data.metadata;
            } catch (e) {
                this.inspectError = 'Network error during inspection.';
            } finally {
                this.inspecting = false;
            }
        },
        async queueDownload() {
            this.queuing = true;
            this.queueError = '';
            try {
                const res = await fetch('{{ route("tools.video.downloader.queue") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        url: this.url,
                        output_format: this.outputFormat,
                        resolution: this.resolution,
                        authorized_confirmed: this.authorizedConfirmed ? 1 : 0
                    })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.queueError = data.message || 'Could not queue download.';
                } else {
                    this.activeJob = data.job;
                    this.pollStatus(data.job.uuid);
                }
            } catch (e) {
                this.queueError = 'Network error while queuing job.';
            } finally {
                this.queuing = false;
            }
        },
        pollStatus(uuid) {
            if (this.pollTimer) clearInterval(this.pollTimer);
            this.pollTimer = setInterval(async () => {
                try {
                    const res = await fetch(`{{ url('/tools/video/jobs') }}/${uuid}`, { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    if (data.ok) {
                        this.activeJob = data.job;
                        if (['completed', 'failed', 'expired'].includes(data.job.status)) {
                            clearInterval(this.pollTimer);
                        }
                    }
                } catch (e) {}
            }, 2000);
        }
    };
}
</script>
@endpush
@endsection
