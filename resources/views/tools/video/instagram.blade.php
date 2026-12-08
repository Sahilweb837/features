@extends('layouts.app')

@section('title', 'Instagram Professional Video & Reel Tool (Meta Graph OAuth) | ToolsWallet')
@section('meta_description', '✓ Connect your Instagram Professional account via official Meta Graph API OAuth, inspect Reel/Post metadata, download authorized media, and convert user-owned videos to MP4/MP3.')
@section('meta_keywords', 'instagram video tool, instagram reel metadata, meta graph api oauth, authorized instagram download, convert video to mp4 mp3, toolswallet')
@section('canonical', route('tools.video.instagram'))
@section('breadcrumb', 'Video Studio › Instagram Video Tool')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10 space-y-8" x-data="instagramVideoStudio()">
    <!-- Clean Centered SaaS Hero + Large URL Bar -->
    <section class="studio-card p-6 sm:p-10 text-center space-y-5">
        <div class="flex items-center justify-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
            </div>
            <span class="font-mono text-xs uppercase tracking-widest text-coco-500">Video &amp; Media Studio</span>
        </div>

        <div class="space-y-2 max-w-2xl mx-auto">
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-obsidian dark:text-alabaster">Instagram Video &amp; Reel Tool</h1>
            <p class="text-sm sm:text-base text-coco-600 dark:text-coco-300">
                Access your authorized Instagram Professional Reel &amp; Post media via official Meta Graph API OAuth, or convert your own video files to MP4 &amp; MP3 online free.
            </p>
        </div>

        <form @submit.prevent="fetchMedia(false)" class="max-w-3xl mx-auto flex flex-col sm:flex-row gap-3 pt-1">
            <input type="url"
                   x-model="url"
                   required
                   placeholder="Paste your Instagram Reel or Post URL (https://www.instagram.com/reel/...)"
                   class="studio-input flex-1 text-sm sm:text-base py-4 px-5">
            <button type="submit" :disabled="loadingMedia" class="studio-btn-primary px-8 py-4 text-sm shrink-0">
                <span x-show="!loadingMedia">Inspect &amp; Options</span>
                <span x-show="loadingMedia">Checking Graph API...</span>
            </button>
        </form>

        <div class="flex flex-wrap items-center justify-center gap-3 text-xs text-coco-500">
            <span>Only download or convert content you own or have permission to use.</span>
            <span>&middot;</span>
            <a href="{{ route('tools.video.youtube') }}" class="underline font-medium hover:text-obsidian dark:hover:text-alabaster">YouTube Video Tool &#8599;</a>
        </div>

        <p x-show="mediaError" x-text="mediaError" class="text-xs font-mono text-terracotta"></p>

        <template x-if="media">
            <div class="text-left p-5 rounded-2xl bg-coco-50/70 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border grid grid-cols-1 md:grid-cols-3 gap-5 items-center mt-4">
                <div class="md:col-span-1">
                    <template x-if="media.thumbnail_url">
                        <img :src="media.thumbnail_url" alt="Instagram Media Preview" class="w-full rounded-xl object-cover aspect-square border border-coco-200/70 dark:border-obsidian-border">
                    </template>
                </div>
                <div class="md:col-span-2 space-y-3">
                    <div class="font-mono text-[11px] uppercase text-coco-500" x-text="(media.media_product_type || media.media_type) + (media.username ? ' · @' + media.username : '')"></div>
                    <p class="text-sm text-obsidian dark:text-alabaster line-clamp-3" x-text="media.caption || 'No caption'"></p>
                    <div class="flex flex-wrap gap-2.5 pt-1">
                        <template x-if="media.authorized_download_available">
                            <button type="button" @click="fetchMedia(true)" class="studio-btn-primary text-xs">
                                Queue Authorized Download
                            </button>
                        </template>
                        <template x-if="!media.authorized_download_available">
                            <span class="text-xs font-mono text-coco-500">Download is only enabled when Meta Graph API explicitly returns an authorized media URL.</span>
                        </template>
                    </div>
                </div>
            </div>
        </template>
    </section>

    <!-- 3-Column Feature Highlights -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="studio-card p-5 space-y-1.5">
            <h2 class="font-serif text-xl text-obsidian dark:text-alabaster">Meta Graph OAuth</h2>
            <p class="text-xs text-coco-600 dark:text-coco-300 leading-relaxed">Connect your Instagram Professional account securely to inspect and download authorized Reel &amp; Post media.</p>
        </div>
        <div class="studio-card p-5 space-y-1.5">
            <h2 class="font-serif text-xl text-obsidian dark:text-alabaster">MP4 &amp; MP3 Formats</h2>
            <p class="text-xs text-coco-600 dark:text-coco-300 leading-relaxed">Convert your own uploaded videos to 1080p/720p MP4, compressed MP4, or 192 kbps MP3 audio tracks.</p>
        </div>
        <div class="studio-card p-5 space-y-1.5">
            <h2 class="font-serif text-xl text-obsidian dark:text-alabaster">Encrypted &amp; Private</h2>
            <p class="text-xs text-coco-600 dark:text-coco-300 leading-relaxed">OAuth tokens are encrypted at rest and temporary video files are automatically cleaned every hour.</p>
        </div>
    </section>

    <!-- Meta Graph API OAuth Card -->
    <div class="studio-card p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Meta Graph API Authorization</h2>
                @if($connectedAccount)
                    <span class="font-mono text-[11px] px-2.5 py-0.5 rounded-full border border-sage/40 text-sage bg-sage/5">Connected</span>
                @else
                    <span class="font-mono text-[11px] px-2.5 py-0.5 rounded-full border border-coco-300 text-coco-500">Not Connected</span>
                @endif
            </div>
            @if($connectedAccount)
                <p class="text-xs text-coco-600 dark:text-coco-300 font-mono">
                    Account: <strong>{{ $connectedAccount['username'] ? '@' . $connectedAccount['username'] : $connectedAccount['account_id'] }}</strong>
                    @if($connectedAccount['expires_at'])
                        &middot; Expires {{ $connectedAccount['expires_at'] }}
                    @endif
                </p>
            @else
                <p class="text-xs text-coco-500">
                    Connect your Instagram Professional / Business account via official Meta OAuth to inspect and download your own authorized media.
                </p>
            @endif
        </div>
        <div class="flex items-center gap-2 shrink-0">
            @if($connectedAccount)
                <form method="POST" action="{{ route('tools.video.instagram.disconnect') }}">
                    @csrf
                    <button type="submit" class="studio-btn-secondary text-xs">Disconnect</button>
                </form>
            @else
                <a href="{{ route('tools.video.instagram.oauth') }}" class="studio-btn-primary text-xs">
                    {{ $igConfigured ? 'Connect Instagram (OAuth)' : 'OAuth Not Configured' }}
                </a>
            @endif
        </div>
    </div>

    <!-- User-Owned Video Upload & FFmpeg Conversion -->
    <div class="studio-card p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">2. User-Owned Video Converter (MP4 / MP3)</h2>
                <p class="text-xs text-coco-500 mt-0.5">Upload your own Reel/video file (up to {{ $maxMb }}MB) for FFmpeg MP4 scaling or MP3 audio extraction.</p>
            </div>
            <span class="font-mono text-[11px] px-2.5 py-1 rounded-full border {{ $ffmpegAvailable ? 'border-sage/40 text-sage bg-sage/5' : 'border-coco-300 text-coco-500' }}">
                {{ $ffmpegAvailable ? 'FFmpeg Ready' : 'FFmpeg Not Detected' }}
            </span>
        </div>

        <form @submit.prevent="startProcessing" class="space-y-4">
            <!-- Quick Download & Conversion Format Presets -->
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="outputFormat='mp4'; resolution='1080p'" :class="outputFormat==='mp4' && resolution==='1080p' ? 'bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-50 dark:bg-obsidian text-coco-600 dark:text-coco-300'" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border font-mono text-xs transition">MP4 1080p Reel</button>
                <button type="button" @click="outputFormat='mp4'; resolution='720p'" :class="outputFormat==='mp4' && resolution==='720p' ? 'bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-50 dark:bg-obsidian text-coco-600 dark:text-coco-300'" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border font-mono text-xs transition">MP4 720p</button>
                <button type="button" @click="outputFormat='compress'; resolution='720p'" :class="outputFormat==='compress' ? 'bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-50 dark:bg-obsidian text-coco-600 dark:text-coco-300'" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border font-mono text-xs transition">Compressed MP4</button>
                <button type="button" @click="outputFormat='mp3'" :class="outputFormat==='mp3' ? 'bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian' : 'bg-coco-50 dark:bg-obsidian text-coco-600 dark:text-coco-300'" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border font-mono text-xs transition">MP3 Audio (192kbps)</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Video File</label>
                    <input type="file" accept="video/mp4,video/quicktime,video/webm,.mp4,.mov,.webm,.mkv,.avi" @change="file = $event.target.files[0]" required class="studio-input text-xs">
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
                    </select>
                </div>
            </div>
            <button type="submit" :disabled="uploading" class="studio-btn-primary text-xs">
                <span x-show="!uploading">Queue Video Processing</span>
                <span x-show="uploading">Uploading &amp; Queuing...</span>
            </button>
        </form>

        <p x-show="processError" x-text="processError" class="text-xs font-mono text-terracotta"></p>

        <template x-if="activeJob">
            <div class="p-5 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border space-y-3">
                <div class="flex items-center justify-between text-xs font-mono">
                    <span class="font-semibold" x-text="activeJob.original_filename || 'Instagram Job'"></span>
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
                    <span class="text-xs font-mono text-coco-500">Output: <strong x-text="activeJob.output_size_kb + ' KB'"></strong></span>
                    <a :href="activeJob.download_url" class="studio-btn-primary text-xs">Download Authorized File</a>
                </div>
            </div>
        </template>
    </div>

    @if($history->isNotEmpty())
        <div class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Recent Activity</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs font-mono">
                    <thead>
                        <tr class="text-left uppercase text-coco-500 border-b border-coco-200 dark:border-obsidian-border">
                            <th class="py-2">Action</th>
                            <th class="py-2">Media / File</th>
                            <th class="py-2">Status</th>
                            <th class="py-2 text-right">Result</th>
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
            <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Creator &amp; Professional Workflow</span>
            <h2 class="font-serif text-2xl sm:text-3xl text-obsidian dark:text-alabaster mt-1">Instagram Reel Metadata &amp; Authorized Video Processing</h2>
            <p class="mt-2">
                Inspect <strong>Instagram Reel and Post metadata</strong> safely through official <strong>Meta Graph API OAuth</strong> for your connected Professional or Business account, download authorized media only when explicitly permitted by the API, and convert or compress your own uploaded videos into <strong>MP4 (1080p/720p/480p)</strong> or <strong>MP3 audio</strong> via FFmpeg background queues.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="p-4 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border space-y-1.5">
                <h3 class="font-semibold text-sm text-obsidian dark:text-alabaster">Authorized Meta Graph OAuth</h3>
                <p class="text-coco-600 dark:text-coco-300">Validates official `instagram.com/reel/` and `/p/` URLs, blocks SSRF hosts, encrypts OAuth tokens at rest, and never scrapes private content.</p>
            </div>
            <div class="p-4 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border space-y-1.5">
                <h3 class="font-semibold text-sm text-obsidian dark:text-alabaster">FFmpeg + FFprobe Media Engine</h3>
                <p class="text-coco-600 dark:text-coco-300">Transcode MOV/WebM/MP4 uploads, extract 192 kbps MP3 audio, generate JPEG thumbnails, and auto-clean temporary files hourly.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 pt-2 text-xs">
            <a href="{{ route('seo.landing', ['slug' => 'instagram-reel-metadata-inspector']) }}" class="p-3 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border hover:border-coco-400 transition font-medium">Instagram Reel Metadata Inspector &rarr;</a>
            <a href="{{ route('seo.landing', ['slug' => 'convert-mov-to-instagram-mp4-online']) }}" class="p-3 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border hover:border-coco-400 transition font-medium">Convert MOV to Instagram MP4 &rarr;</a>
            <a href="{{ route('seo.howto', ['slug' => 'how-to-compress-image-online']) }}" class="p-3 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border hover:border-coco-400 transition font-medium">How to Compress Image Online &rarr;</a>
        </div>
    </section>

    @include('components.tool-seo-guide')
</div>

@push('scripts')
<script>
function instagramVideoStudio() {
    return {
        url: '',
        loadingMedia: false,
        mediaError: '',
        media: null,
        file: null,
        outputFormat: 'mp4',
        resolution: '720p',
        uploading: false,
        processError: '',
        activeJob: null,
        pollTimer: null,
        async fetchMedia(queueDownload) {
            this.loadingMedia = true;
            this.mediaError = '';
            try {
                const res = await fetch('{{ route("tools.video.instagram.media") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ url: this.url, queue_download: queueDownload })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.mediaError = data.message || 'Could not access media.';
                } else {
                    this.media = data.media;
                    if (queueDownload && data.job_uuid) {
                        this.activeJob = { uuid: data.job_uuid, original_filename: 'Instagram Authorized Media', status: data.status, progress: 15, download_available: false };
                        this.pollStatus(data.job_uuid);
                    }
                }
            } catch (e) {
                this.mediaError = 'Network error while contacting Instagram Graph API.';
            } finally {
                this.loadingMedia = false;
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
            fd.append('platform', 'instagram');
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
