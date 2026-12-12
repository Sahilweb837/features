@extends('layouts.app')

@section('title', 'Control Center — ToolsWallet')
@section('robots', 'noindex, nofollow, noarchive')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8" x-data="adminTelemetry()">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-coco-200 dark:border-obsidian-border pb-6">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Admin Command Center</span>
            <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Platform Telemetry &amp; Security</h1>
        </div>
        <div class="flex items-center gap-2 font-mono text-xs text-coco-500">
            <span class="w-2 h-2 rounded-full bg-sage"></span>
            <span>Refreshes every 5 seconds &middot; <span x-text="stats.server_time"></span></span>
        </div>
    </div>

    <!-- Real-Time KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6 gap-4">
        <div class="studio-card p-5">
            <span class="font-mono text-[11px] uppercase text-coco-500">Total Users</span>
            <div class="font-mono text-3xl font-bold mt-1 tabular-nums" x-text="stats.total_users"></div>
            <div class="text-[11px] text-terracotta font-mono mt-1"><span x-text="stats.suspended_users"></span> suspended</div>
        </div>
        <div class="studio-card p-5">
            <span class="font-mono text-[11px] uppercase text-coco-500">Live Visitors (5m)</span>
            <div class="font-mono text-3xl font-bold text-sage mt-1 tabular-nums" x-text="stats.realtime_visitors_5m ?? 0"></div>
            <div class="text-[11px] text-coco-500 font-mono mt-1">Distinct sessions in five minutes</div>
        </div>
        <div class="studio-card p-5">
            <span class="font-mono text-[11px] uppercase text-coco-500">Page Views Today</span>
            <div class="font-mono text-3xl font-bold mt-1 tabular-nums" x-text="stats.views_today ?? 0"></div>
            <div class="text-[11px] text-coco-500 font-mono mt-1"><span x-text="stats.total_views ?? 0"></span> recorded all time</div>
        </div>
        <div class="studio-card p-5">
            <span class="font-mono text-[11px] uppercase text-coco-500">Runs Today</span>
            <div class="font-mono text-3xl font-bold text-coco-600 dark:text-coco-300 mt-1 tabular-nums" x-text="stats.runs_today"></div>
            <div class="text-[11px] text-coco-500 font-mono mt-1"><span x-text="stats.total_runs"></span> all-time</div>
        </div>
        <div class="studio-card p-5">
            <span class="font-mono text-[11px] uppercase text-coco-500">Avg Execution</span>
            <div class="font-mono text-3xl font-bold mt-1 tabular-nums" x-text="stats.avg_ms + 'ms'"></div>
            <div class="text-[11px] text-coco-500 font-mono mt-1">Last 24 hours</div>
        </div>
        <div class="studio-card p-5">
            <span class="font-mono text-[11px] uppercase text-coco-500">Saved Records</span>
            <div class="font-mono text-2xl font-bold mt-1 tabular-nums" x-text="stats.seo_audits_count + ' / ' + stats.typing_tests_count"></div>
            <div class="text-[11px] text-coco-500 font-mono mt-1">Audits / Typing</div>
        </div>
    </div>

    <section class="studio-card p-6">
        <h2 class="font-serif text-2xl mb-3">Latest 20 page visits</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr><th>Time</th><th>Page</th><th>Device</th><th>Source</th></tr></thead>
                <tbody>
                    <template x-for="visit in stats.recent_visits" :key="visit.id">
                        <tr>
                            <td class="py-2" x-text="new Date(visit.created_at).toLocaleString()"></td>
                            <td class="break-all" x-text="visit.path"></td>
                            <td x-text="visit.device_type"></td>
                            <td x-text="visit.referrer_host"></td>
                        </tr>
                    </template>
                    <template x-if="!stats.recent_visits.length"><tr><td colspan="4" class="py-3">No page visits recorded yet.</td></tr></template>
                </tbody>
            </table>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-5" aria-labelledby="page-insights-title">
        <div class="studio-card p-6 lg:col-span-2">
            <div class="flex flex-wrap items-baseline justify-between gap-2 mb-3">
                <h2 id="page-insights-title" class="font-serif text-2xl">Most viewed pages</h2>
                <span class="text-xs text-coco-500">Recorded page views, last 7 days</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-coco-500 border-b border-coco-200 dark:border-obsidian-border"><th class="py-2">Path</th><th class="py-2 text-right">Views</th></tr></thead>
                    <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border">
                        <template x-for="page in (stats.top_pages || [])" :key="page.path">
                            <tr><td class="py-2.5 font-mono text-xs break-all" x-text="page.path"></td><td class="py-2.5 text-right tabular-nums" x-text="page.views"></td></tr>
                        </template>
                        <template x-if="!(stats.top_pages || []).length"><tr><td colspan="2" class="py-4 text-sm text-coco-500">No page views recorded yet. Public page visits appear here after the first request.</td></tr></template>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="studio-card p-6">
            <h2 class="font-serif text-2xl mb-1">Referrers</h2>
            <p class="text-xs text-coco-500 mb-3">Source host, last 7 days</p>
            <ul class="divide-y divide-coco-100 dark:divide-obsidian-border">
                <template x-for="source in (stats.top_sources || [])" :key="source.referrer_host">
                    <li class="flex justify-between gap-3 py-2 text-sm"><span class="truncate" x-text="source.referrer_host || 'Direct'"></span><span class="font-mono tabular-nums" x-text="source.views"></span></li>
                </template>
                <template x-if="!(stats.top_sources || []).length"><li class="py-3 text-sm text-coco-500">No referral sources recorded yet.</li></template>
            </ul>
        </div>
    </section>

    <!-- Live Activity + Global Settings -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="studio-card p-6 lg:col-span-2">
            <h2 class="font-serif text-2xl mb-4">Live Execution Feed</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs font-mono">
                    <thead>
                        <tr class="text-left uppercase text-coco-500 border-b border-coco-200 dark:border-obsidian-border">
                            <th class="py-2">Tool</th>
                            <th class="py-2">User</th>
                            <th class="py-2">Status</th>
                            <th class="py-2">Speed</th>
                            <th class="py-2 text-right">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border">
                        <template x-for="row in stats.recent_activity" :key="row.id">
                            <tr>
                                <td class="py-2.5 font-sans font-medium text-sm" x-text="row.tool"></td>
                                <td class="py-2.5 text-coco-600 dark:text-coco-300" x-text="row.user"></td>
                                <td class="py-2.5">
                                    <span :class="row.status === 'success' ? 'text-sage' : 'text-terracotta'" x-text="row.status"></span>
                                </td>
                                <td class="py-2.5" x-text="row.execution_ms + 'ms'"></td>
                                <td class="py-2.5 text-right text-coco-400" x-text="row.time"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="studio-card p-6">
            <h2 class="font-serif text-2xl mb-4">Global Security Settings</h2>
            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
                @csrf
                <label class="flex items-center justify-between p-3 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border cursor-pointer">
                    <span class="text-xs font-semibold">Maintenance Mode</span>
                    <input type="checkbox" name="maintenance_mode" value="1" {{ $settings['maintenance_mode'] ? 'checked' : '' }} class="rounded">
                </label>

                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Max Image Upload (MB)</label>
                    <input type="number" name="max_upload_mb" min="1" max="50" value="{{ $settings['max_upload_mb'] }}" class="studio-input font-mono">
                </div>

                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Platform Tagline</label>
                    <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] }}" class="studio-input text-xs">
                </div>

                <button type="submit" class="studio-btn-primary w-full">Save Settings</button>
            </form>
        </div>
    </div>

    <!-- Tool Controls -->
    <div class="studio-card p-6">
        <h2 class="font-serif text-2xl mb-4">Tool Access &amp; Rate Limits</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left font-mono text-xs uppercase text-coco-500 border-b border-coco-200 dark:border-obsidian-border">
                        <th class="py-2">Tool</th>
                        <th class="py-2">Category</th>
                        <th class="py-2">Total Runs</th>
                        <th class="py-2">Rate Limit / Min</th>
                        <th class="py-2">Status</th>
                        <th class="py-2 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border">
                    @foreach($tools as $tool)
                        <tr>
                            <td class="py-3 font-medium">{{ $tool->name }}</td>
                            <td class="py-3 font-mono text-xs uppercase text-coco-500">{{ $tool->category }}</td>
                            <td class="py-3 font-mono text-xs tabular-nums">{{ number_format($tool->usage_count) }}</td>
                            <td class="py-3">
                                <form method="POST" action="{{ route('admin.tools.update', $tool) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="rate_limit_per_min" value="{{ $tool->rate_limit_per_min }}" min="1" max="1000" class="studio-input !w-20 !py-1 font-mono text-xs">
                                    <button type="submit" class="studio-btn-secondary !py-1 !px-2.5 text-xs">Save</button>
                                </form>
                            </td>
                            <td class="py-3">
                                <span class="studio-badge font-mono {{ $tool->is_active ? 'bg-sage/15 text-sage' : 'bg-terracotta/15 text-terracotta' }}">
                                    {{ $tool->is_active ? 'ACTIVE' : 'DISABLED' }}
                                </span>
                            </td>
                            <td class="py-3 text-right">
                                <form method="POST" action="{{ route('admin.tools.toggle', $tool) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="studio-btn-secondary !py-1 !px-3 text-xs">
                                        {{ $tool->is_active ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- User Management -->
    <div class="studio-card p-6">
        <h2 class="font-serif text-2xl mb-4">User &amp; RBAC Management</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left font-mono text-xs uppercase text-coco-500 border-b border-coco-200 dark:border-obsidian-border">
                        <th class="py-2">Name</th>
                        <th class="py-2">Email</th>
                        <th class="py-2">Role</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Last Active</th>
                        <th class="py-2 text-right">Security</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border">
                    @foreach($users as $u)
                        <tr>
                            <td class="py-3 font-medium">{{ $u->name }}</td>
                            <td class="py-3 font-mono text-xs">{{ $u->email }}</td>
                            <td class="py-3">
                                <form method="POST" action="{{ route('admin.users.role', $u) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="studio-input !w-32 !py-1 text-xs font-mono" {{ $u->id === auth()->id() ? 'disabled' : '' }}>
                                        @foreach(['user', 'moderator', 'admin'] as $role)
                                            <option value="{{ $role }}" {{ $u->role === $role ? 'selected' : '' }}>{{ $role }}</option>
                                        @endforeach
                                    </select>
                                    @if($u->id !== auth()->id())
                                        <button type="submit" class="studio-btn-secondary !py-1 !px-2 text-xs">Set</button>
                                    @endif
                                </form>
                            </td>
                            <td class="py-3">
                                <span class="studio-badge font-mono {{ $u->status === 'active' ? 'bg-sage/15 text-sage' : 'bg-terracotta/15 text-terracotta' }}">
                                    {{ strtoupper($u->status) }}
                                </span>
                            </td>
                            <td class="py-3 font-mono text-xs text-coco-500">{{ $u->last_active_at?->diffForHumans() ?? 'Never' }}</td>
                            <td class="py-3 text-right">
                                @if($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="studio-btn-secondary !py-1 !px-3 text-xs">
                                            {{ $u->status === 'active' ? 'Suspend' : 'Activate' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="font-mono text-xs text-coco-400">Current Admin</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>

    <!-- Real-Time Visitor Sources & Top Pages Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="studio-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-2xl">Traffic Sources (7d)</h2>
                <span class="font-mono text-xs text-coco-500"><span x-text="stats.total_views ?? 0"></span> total views</span>
            </div>
            <div class="space-y-2 text-xs font-mono">
                <template x-for="src in (stats.top_sources || [])" :key="src.referrer_host">
                    <div class="flex items-center justify-between p-2.5 rounded-lg bg-coco-50 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border">
                        <span class="font-medium truncate" x-text="src.referrer_host"></span>
                        <span class="font-bold text-obsidian dark:text-alabaster" x-text="src.views + ' views'"></span>
                    </div>
                </template>
                <p x-show="!stats.top_sources || stats.top_sources.length === 0" class="text-coco-400">No visits recorded yet.</p>
            </div>
        </div>

        <div class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl">Top Viewed Pages (7d)</h2>
            <div class="space-y-2 text-xs font-mono">
                <template x-for="pg in (stats.top_pages || [])" :key="pg.path">
                    <div class="flex items-center justify-between gap-2 p-2.5 rounded-lg bg-coco-50 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border">
                        <span class="truncate" x-text="pg.path"></span>
                        <span class="font-bold shrink-0" x-text="pg.views"></span>
                    </div>
                </template>
                <p x-show="!stats.top_pages || stats.top_pages.length === 0" class="text-coco-400">No page views recorded yet.</p>
            </div>
        </div>

        <div class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl">Devices (7d)</h2>
            <div class="space-y-2 text-xs font-mono">
                <template x-for="dev in (stats.device_breakdown || [])" :key="dev.device_type">
                    <div class="flex items-center justify-between p-2.5 rounded-lg bg-coco-50 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border">
                        <span x-text="dev.device_type"></span>
                        <span class="font-bold" x-text="dev.views + ' views'"></span>
                    </div>
                </template>
                <p x-show="!stats.device_breakdown || stats.device_breakdown.length === 0" class="text-coco-400">No device data yet.</p>
            </div>
        </div>
    </div>

    <!-- Video Processing & Platform API Command -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="studio-card p-6 lg:col-span-2 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-serif text-2xl">Video Processing &amp; Queue Telemetry</h2>
                <form method="POST" action="{{ route('admin.video.cleanup') }}">
                    @csrf
                    <button type="submit" class="studio-btn-secondary text-xs">Clean Expired Temp Files</button>
                </form>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 font-mono text-xs">
                <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border">
                    <div class="text-coco-500 uppercase">Total Jobs</div>
                    <div class="text-2xl font-bold mt-1" x-text="stats.video_jobs_total ?? 0"></div>
                </div>
                <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border">
                    <div class="text-coco-500 uppercase">Successful</div>
                    <div class="text-2xl font-bold text-sage mt-1" x-text="stats.video_jobs_completed ?? 0"></div>
                </div>
                <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border">
                    <div class="text-coco-500 uppercase">Failed</div>
                    <div class="text-2xl font-bold text-terracotta mt-1" x-text="stats.video_jobs_failed ?? 0"></div>
                </div>
                <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border">
                    <div class="text-coco-500 uppercase">Temp Storage</div>
                    <div class="text-2xl font-bold mt-1" x-text="(stats.video_storage_mb ?? 0) + ' MB'"></div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs font-mono">
                    <thead>
                        <tr class="text-left uppercase text-coco-500 border-b border-coco-200 dark:border-obsidian-border">
                            <th class="py-2">Platform</th>
                            <th class="py-2">Action</th>
                            <th class="py-2">User</th>
                            <th class="py-2">Status</th>
                            <th class="py-2 text-right">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border">
                        <template x-for="vj in (stats.recent_video_jobs || [])" :key="vj.uuid">
                            <tr>
                                <td class="py-2 uppercase" x-text="vj.platform"></td>
                                <td class="py-2" x-text="vj.action"></td>
                                <td class="py-2" x-text="vj.user"></td>
                                <td class="py-2" :class="vj.status === 'completed' ? 'text-sage' : (vj.status === 'failed' ? 'text-terracotta' : 'text-coco-500')" x-text="vj.status"></td>
                                <td class="py-2 text-right text-coco-400" x-text="vj.time"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="studio-card p-6">
            <h2 class="font-serif text-2xl mb-4">Video &amp; Platform API Config</h2>
            <form method="POST" action="{{ route('admin.video.settings') }}" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-coco-500 mb-1">Max Video (MB)</label>
                        <input type="number" name="video_max_upload_mb" min="5" max="1024" value="{{ $settings['video_max_upload_mb'] }}" class="studio-input font-mono text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-coco-500 mb-1">Rate Limit / Min</label>
                        <input type="number" name="video_rate_limit_per_min" min="1" max="200" value="{{ $settings['video_rate_limit_per_min'] }}" class="studio-input font-mono text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-mono uppercase text-coco-500 mb-1">
                        YouTube Data API Key ({{ $settings['youtube_api_configured'] ? 'Configured' : 'Not Set' }})
                    </label>
                    <input type="password" name="youtube_api_key" placeholder="Leave blank to keep existing" autocomplete="off" class="studio-input font-mono text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-mono uppercase text-coco-500 mb-1">
                        Meta App ID ({{ $settings['meta_api_configured'] ? 'Configured' : 'Not Set' }})
                    </label>
                    <input type="text" name="meta_app_id" placeholder="Leave blank to keep existing" autocomplete="off" class="studio-input font-mono text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-mono uppercase text-coco-500 mb-1">Meta App Secret</label>
                    <input type="password" name="meta_app_secret" placeholder="Leave blank to keep existing" autocomplete="off" class="studio-input font-mono text-xs">
                </div>
                <button type="submit" class="studio-btn-primary w-full text-xs">Save Video &amp; API Settings</button>
            </form>
        </div>
    </div>

    <!-- Admin Audit Logs -->
    <div class="studio-card p-6">
        <h2 class="font-serif text-2xl mb-4">Immutable Admin Audit Trail</h2>
        <div class="space-y-2 font-mono text-xs">
            @forelse($auditLogs as $log)
                <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <strong class="text-coco-600 dark:text-coco-300">{{ $log->action }}</strong>
                        <span class="text-coco-500 ml-2">by {{ $log->admin?->email }}</span>
                        <span class="text-coco-400 ml-2">{{ json_encode($log->details_json) }}</span>
                    </div>
                    <span class="text-coco-400">{{ $log->created_at->diffForHumans() }} &middot; {{ $log->ip_address }}</span>
                </div>
            @empty
                <p class="text-sm text-coco-500 font-sans">No admin changes recorded yet.</p>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
function adminTelemetry() {
    return {
        stats: @json($stats),
        init() {
            setInterval(async () => {
                try {
                    const res = await fetch('{{ route("admin.telemetry") }}', { headers: { 'Accept': 'application/json' } });
                    if (res.ok) this.stats = await res.json();
                } catch (e) {}
            }, 5000);
        }
    };
}
</script>
@endpush
@endsection
