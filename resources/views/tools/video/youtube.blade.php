@extends('layouts.app')

@section('title', 'YouTube Video Metadata & Authorized Converter (2026) | ToolsWallet')
@section('meta_description', '✓ Inspect YouTube video metadata (title, thumbnail, channel, duration) via official YouTube Data API, access YouTube Studio for your uploads, and convert authorized videos to MP4/MP3.')
@section('meta_keywords', 'youtube video tool, youtube metadata checker, youtube studio download, convert video to mp4 mp3, authorized video converter, toolswallet')
@section('canonical', route('tools.video.youtube'))
@section('breadcrumb', 'Video Studio › YouTube Video Tool')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10 space-y-8" x-data="youtubeVideoStudio()">
    <!-- Clean Centered SaaS Hero + Large URL Bar -->
    <section class="studio-card p-6 sm:p-10 text-center space-y-5">
        <div class="flex items-center justify-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
            </div>
            <span class="font-mono text-xs uppercase tracking-widest text-coco-500">Video &amp; Media Studio</span>
        </div>

        <div class="space-y-2 max-w-2xl mx-auto">
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-obsidian dark:text-alabaster">YouTube Video Tool &amp; Converter</h1>
            <p class="text-sm sm:text-base text-coco-600 dark:text-coco-300">
                Inspect YouTube video &amp; Shorts metadata, download HD thumbnails, jump to YouTube Studio for your own uploads, or convert authorized videos to MP4 &amp; MP3 online free.
            </p>
        </div>

        <form @submit.prevent="fetchMetadata" class="max-w-3xl mx-auto flex flex-col sm:flex-row gap-3 pt-1">
            <input type="url"
                   x-model="url"
                   required
                   placeholder="Paste your YouTube video or Shorts link here (https://www.youtube.com/watch?v=...)"
                   class="studio-input flex-1 text-sm sm:text-base py-4 px-5">
            <button type="submit" :disabled="loadingMeta" class="studio-btn-primary px-8 py-4 text-sm shrink-0">
                <span x-show="!loadingMeta">Inspect &amp; Options</span>
                <span x-show="loadingMeta" class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" class="opacity-25"/><path d="M4 12a8 8 0 0 1 8-8"/></svg>
                    Loading...
                </span>
            </button>
        </form>

        <div class="flex flex-wrap items-center justify-center gap-3 text-xs text-coco-500">
            <span>Only download or convert content you own or have permission to use.</span>
            <span>&middot;</span>
            <span class="font-mono text-sage">{{ $ytConfigured ? 'Data API v3 Ready' : 'No-Key Mode Ready (oEmbed)' }}</span>
            <span>&middot;</span>
            <a href="{{ route('tools.video.instagram') }}" class="underline font-medium hover:text-obsidian dark:hover:text-alabaster">Instagram Video Tool &#8599;</a>
        </div>

        <p x-show="metaError" x-text="metaError" class="text-xs font-mono text-terracotta"></p>

        <!-- Metadata Result Card -->
        <template x-if="metadata">
            <div class="text-left p-5 rounded-2xl bg-coco-50/70 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border grid grid-cols-1 md:grid-cols-3 gap-5 items-center mt-4">
                <div class="md:col-span-1">
                    <img :src="metadata.thumbnail" :alt="metadata.title" class="w-full rounded-xl object-cover aspect-video border border-coco-200/70 dark:border-obsidian-border">
                </div>
                <div class="md:col-span-2 space-y-3">
                    <div>
                        <div class="font-mono text-[11px] uppercase text-coco-500" x-text="metadata.channel"></div>
                        <h3 class="font-serif text-2xl text-obsidian dark:text-alabaster mt-0.5" x-text="metadata.title"></h3>
                    </div>
                    <div class="flex flex-wrap gap-2.5 font-mono text-xs text-coco-600 dark:text-coco-300">
                        <span class="px-2.5 py-1 rounded-lg bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border">
                            Duration: <strong x-text="metadata.duration_formatted"></strong>
                        </span>
                        <span class="px-2.5 py-1 rounded-lg bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border">
                            ID: <strong x-text="metadata.video_id"></strong>
                        </span>
                        <template x-if="metadata.view_count !== null">
                            <span class="px-2.5 py-1 rounded-lg bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border">
                                Views: <strong x-text="Number(metadata.view_count).toLocaleString()"></strong>
                            </span>
                        </template>
                    </div>
                    <p class="text-xs text-coco-500 leading-relaxed" x-text="metadata.api_notice"></p>
                    <div class="flex flex-wrap gap-2.5 pt-1">
                        <a :href="metadata.studio_download_url" target="_blank" rel="noopener noreferrer" class="studio-btn-primary text-xs">
                            Download Own Video (YouTube Studio) &#8599;
                        </a>
                        <a :href="'{{ route('tools.video.youtube.thumbnail') }}?id=' + metadata.video_id" class="studio-btn-secondary text-xs">
                            Download Thumbnail (JPG)
                        </a>
                        <a :href="metadata.watch_url" target="_blank" rel="noopener noreferrer" class="studio-btn-secondary text-xs">
                            Watch on YouTube &#8599;
                        </a>
                    </div>
                </div>
            </div>
        </template>
    </section>

    <!-- 3-Column Feature Highlights & Live YouTube Tools -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('tools.studio', ['slug' => 'youtube-thumbnail-downloader']) }}" class="studio-card p-5 space-y-1.5 hover:border-[#126f47] transition group">
            <span class="font-mono text-[10px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">Live Tool</span>
            <h2 class="font-serif text-xl text-obsidian dark:text-alabaster group-hover:underline">YouTube Thumbnail Downloader &nearr;</h2>
            <p class="text-xs text-coco-600 dark:text-coco-300 leading-relaxed">Preview and download 4K/MaxRes (1280x720), SD, HQ, and MQ thumbnails from any YouTube URL or video ID.</p>
        </a>
        <a href="{{ route('tools.studio', ['slug' => 'youtube-seo-optimizer']) }}" class="studio-card p-5 space-y-1.5 hover:border-[#126f47] transition group">
            <span class="font-mono text-[10px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">Live Tool</span>
            <h2 class="font-serif text-xl text-obsidian dark:text-alabaster group-hover:underline">YouTube SEO Title &amp; Tag Optimizer &nearr;</h2>
            <p class="text-xs text-coco-600 dark:text-coco-300 leading-relaxed">Check title character length, generate searchable video tags and hashtags, and build SEO descriptions.</p>
        </a>
        <a href="{{ route('tools.studio', ['slug' => 'youtube-timestamp-generator']) }}" class="studio-card p-5 space-y-1.5 hover:border-[#126f47] transition group">
            <span class="font-mono text-[10px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">Live Tool</span>
            <h2 class="font-serif text-xl text-obsidian dark:text-alabaster group-hover:underline">YouTube Chapter &amp; Timestamp Maker &nearr;</h2>
            <p class="text-xs text-coco-600 dark:text-coco-300 leading-relaxed">Format clean 00:00 video chapters with automatic validation for YouTube description rules.</p>
        </a>
    </section>

    <!-- Authorized Video Upload & FFmpeg Processing -->
    <div class="studio-card p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Authorized Video Converter (MP4 / MP3)</h2>
                <p class="text-xs text-coco-500 mt-0.5">Upload your own video file (up to {{ $maxMb }}MB) for background FFmpeg MP4 scaling, compression, or MP3 audio extraction.</p>
            </div>
            <span class="font-mono text-[11px] px-2.5 py-1 rounded-full border {{ $ffmpegAvailable ? 'border-sage/40 text-sage bg-sage/5' : 'border-coco-300 text-coco-500' }}">
                {{ $ffmpegAvailable ? 'FFmpeg Ready' : 'FFmpeg Not Detected' }}
            </span>
        </div>

        <form @submit.prevent="startProcessing" class="space-y-4">
            <!-- Quick Download & Conversion Format Presets -->
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="outputFormat='mp4'; resolution='1080p'" :class="outputFormat==='mp4' && resolution==='1080p' ? 'bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-50 dark:bg-obsidian text-coco-600 dark:text-coco-300'" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border font-mono text-xs transition">MP4 1080p HD</button>
                <button type="button" @click="outputFormat='mp4'; resolution='720p'" :class="outputFormat==='mp4' && resolution==='720p' ? 'bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-50 dark:bg-obsidian text-coco-600 dark:text-coco-300'" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border font-mono text-xs transition">MP4 720p</button>
                <button type="button" @click="outputFormat='mp4'; resolution='480p'" :class="outputFormat==='mp4' && resolution==='480p' ? 'bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-50 dark:bg-obsidian text-coco-600 dark:text-coco-300'" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border font-mono text-xs transition">MP4 480p</button>
                <button type="button" @click="outputFormat='compress'; resolution='720p'" :class="outputFormat==='compress' ? 'bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-50 dark:bg-obsidian text-coco-600 dark:text-coco-300'" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border font-mono text-xs transition">Compressed MP4</button>
                <button type="button" @click="outputFormat='mp3'" :class="outputFormat==='mp3' ? 'bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-50 dark:bg-obsidian text-coco-600 dark:text-coco-300'" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border font-mono text-xs transition">MP3 Audio (192kbps)</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Authorized Video File</label>
                    <input type="file" accept="video/mp4,video/quicktime,video/webm,video/x-matroska,.mp4,.mov,.webm,.mkv,.avi" @change="file = $event.target.files[0]" required class="studio-input text-xs">
                </div>
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Output Format</label>
                    <select x-model="outputFormat" class="studio-input text-xs font-mono">
                        <option value="mp4">MP4 Video (H.264 / AAC)</option>
                        <option value="compress">Compress Video (Smaller MP4)</option>
                        <option value="mp3">MP3 Audio Extraction (192 kbps)</option>
                    </select>
                </div>
                <div x-show="outputFormat !== 'mp3'">
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Target Resolution</label>
                    <select x-model="resolution" class="studio-input text-xs font-mono">
                        <option value="original">Original Resolution</option>
                        <option value="1080p">1080p Full HD</option>
                        <option value="720p">720p HD</option>
                        <option value="480p">480p SD</option>
                        <option value="360p">360p Compact</option>
                    </select>
                </div>
            </div>

            <button type="submit" :disabled="uploading" class="studio-btn-primary text-xs">
                <span x-show="!uploading">Queue Video Processing</span>
                <span x-show="uploading">Uploading &amp; Queuing...</span>
            </button>
        </form>

        <p x-show="processError" x-text="processError" class="text-xs font-mono text-terracotta"></p>

        <!-- Live Job Progress -->
        <template x-if="activeJob">
            <div class="p-5 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border space-y-3">
                <div class="flex items-center justify-between text-xs font-mono">
                    <span class="font-semibold text-obsidian dark:text-alabaster" x-text="activeJob.original_filename || 'Video Job'"></span>
                    <span class="uppercase" :class="activeJob.status === 'completed' ? 'text-sage' : (activeJob.status === 'failed' ? 'text-terracotta' : 'text-coco-500')" x-text="activeJob.status + ' · ' + activeJob.progress + '%'"></span>
                </div>
                <div class="w-full h-2 rounded-full bg-coco-200 dark:bg-obsidian-border overflow-hidden">
                    <div class="h-full bg-obsidian dark:bg-coco-300 transition-all duration-300" :style="'width: ' + activeJob.progress + '%'"></div>
                </div>
                <p x-show="activeJob.error_message" x-text="activeJob.error_message" class="text-xs font-mono text-terracotta"></p>
                <template x-if="activeJob.thumbnail_url || activeJob.probe">
                    <div class="flex flex-wrap items-center gap-4 pt-1 text-xs font-mono text-coco-600 dark:text-coco-300">
                        <img x-show="activeJob.thumbnail_url" :src="activeJob.thumbnail_url" alt="Video Thumbnail" class="w-28 rounded-lg border border-coco-200 dark:border-obsidian-border">
                        <div x-show="activeJob.probe" class="space-y-0.5">
                            <div x-show="activeJob.probe?.width">Resolution: <strong x-text="activeJob.probe?.width + '×' + activeJob.probe?.height"></strong></div>
                            <div x-show="activeJob.probe?.duration_formatted">Duration: <strong x-text="activeJob.probe?.duration_formatted"></strong></div>
                            <div x-show="activeJob.probe?.video_codec">Codec: <strong x-text="activeJob.probe?.video_codec"></strong></div>
                        </div>
                    </div>
                </template>
                <div x-show="activeJob.download_available" class="flex items-center justify-between pt-1">
                    <span class="text-xs font-mono text-coco-500">Output size: <strong x-text="activeJob.output_size_kb + ' KB'"></strong></span>
                    <a :href="activeJob.download_url" class="studio-btn-primary text-xs">Download Authorized File</a>
                </div>
            </div>
        </template>
    </div>

    <!-- Recent Processing History -->
    @if($history->isNotEmpty())
        <div class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Recent Activity</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs font-mono">
                    <thead>
                        <tr class="text-left uppercase text-coco-500 border-b border-coco-200 dark:border-obsidian-border">
                            <th class="py-2">Action</th>
                            <th class="py-2">Target</th>
                            <th class="py-2">Status</th>
                            <th class="py-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border">
                        @foreach($history as $item)
                            <tr>
                                <td class="py-2.5 uppercase">{{ $item->action }}</td>
                                <td class="py-2.5 truncate max-w-xs">{{ $item->original_filename ?: $item->external_media_id }}</td>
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

    <!-- Rich SEO Content, Specs & Keyword Guide -->
    <section class="studio-card p-6 sm:p-8 space-y-6 text-sm text-coco-700 dark:text-coco-200 leading-relaxed">
        <div>
            <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Complete Feature &amp; Format Reference</span>
            <h2 class="font-serif text-2xl sm:text-3xl text-obsidian dark:text-alabaster mt-1">YouTube Metadata Inspector &amp; FFmpeg Video Converter</h2>
            <p class="mt-2">
                Whether you are checking a <strong>YouTube video title, channel, and thumbnail</strong> in no-key oEmbed mode, jumping to <strong>YouTube Studio</strong> to download your own uploaded content, or converting and compressing your own video files into <strong>MP4 (1080p, 720p, 480p, 360p)</strong> or <strong>MP3 audio (192 kbps)</strong>, ToolsWallet handles the entire workflow cleanly with zero watermarks.
            </p>
        </div>

        <div class="overflow-hidden rounded-xl border border-coco-200/70 dark:border-obsidian-border">
            <table class="w-full text-left text-xs">
                <thead class="bg-coco-50 dark:bg-obsidian font-mono uppercase text-coco-500 border-b border-coco-200/70 dark:border-obsidian-border">
                    <tr>
                        <th class="py-2.5 px-4">Capability</th>
                        <th class="py-2.5 px-4">Engine / Standard</th>
                        <th class="py-2.5 px-4">Supported Output &amp; Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-coco-200/60 dark:divide-obsidian-border bg-alabaster-pure dark:bg-obsidian-soft">
                    <tr>
                        <td class="py-2.5 px-4 font-semibold">YouTube URL Metadata</td>
                        <td class="py-2.5 px-4 font-mono">oEmbed / Data API v3</td>
                        <td class="py-2.5 px-4">Title, Channel, Thumbnail, Video ID &amp; YouTube Studio link (no API key required)</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 px-4 font-semibold">MP4 Video Conversion</td>
                        <td class="py-2.5 px-4 font-mono">FFmpeg H.264 + AAC</td>
                        <td class="py-2.5 px-4">Original, 1080p Full HD, 720p HD, 480p SD, 360p Compact (`+faststart`)</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 px-4 font-semibold">Video Compression</td>
                        <td class="py-2.5 px-4 font-mono">FFmpeg CRF 28</td>
                        <td class="py-2.5 px-4">Smaller web-ready MP4 files for faster uploads and sharing</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 px-4 font-semibold">MP3 Audio Extraction</td>
                        <td class="py-2.5 px-4 font-mono">libmp3lame 192 kbps</td>
                        <td class="py-2.5 px-4">Clean stereo MP3 extracted from MP4, MOV, WebM, MKV, or AVI</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 px-4 font-semibold">Video Info &amp; Thumbnail</td>
                        <td class="py-2.5 px-4 font-mono">FFprobe + FFmpeg</td>
                        <td class="py-2.5 px-4">Auto-detected resolution, duration, codec &amp; JPEG thumbnail preview</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 pt-2 text-xs">
            <a href="{{ route('seo.landing', ['slug' => 'youtube-video-metadata-checker']) }}" class="p-3 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border hover:border-coco-400 transition font-medium">YouTube Video Metadata Checker &rarr;</a>
            <a href="{{ route('seo.landing', ['slug' => 'convert-mp4-to-mp3-192kbps-online']) }}" class="p-3 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border hover:border-coco-400 transition font-medium">Convert MP4 to MP3 (192 kbps) &rarr;</a>
            <a href="{{ route('tools.image.compress') }}" class="p-3 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border hover:border-coco-400 transition font-medium">Compress Image Online Free &rarr;</a>
        </div>
    </section>

    @include('components.tool-seo-guide')
</div>

@push('scripts')
<script>
function youtubeVideoStudio() {
    return {
        url: '',
        loadingMeta: false,
        metaError: '',
        metadata: null,
        file: null,
        outputFormat: 'mp4',
        resolution: '720p',
        uploading: false,
        processError: '',
        activeJob: null,
        pollTimer: null,
        async fetchMetadata() {
            this.loadingMeta = true;
            this.metaError = '';
            this.metadata = null;
            try {
                const res = await fetch('{{ route("tools.video.youtube.metadata") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ url: this.url })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.metaError = data.message || 'Could not fetch metadata.';
                } else {
                    this.metadata = data.metadata;
                }
            } catch (e) {
                this.metaError = 'Network error while fetching YouTube metadata.';
            } finally {
                this.loadingMeta = false;
            }
        },
        async startProcessing() {
            if (!this.file) return;
            this.uploading = true;
            this.processError = '';
            const fd = new FormData();
            fd.append('video', this.file);
            fd.append('output_format', this.outputFormat);
            fd.append('resolution', this.resolution);
            fd.append('platform', 'youtube');
            try {
                const res = await fetch('{{ route("tools.video.process") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: fd
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.processError = data.message || 'Processing failed.';
                } else {
                    this.activeJob = data.job;
                    this.pollStatus(data.job.uuid);
                }
            } catch (e) {
                this.processError = 'Upload failed.';
            } finally {
                this.uploading = false;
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
