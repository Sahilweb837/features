<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\PageVisit;
use App\Models\SeoAudit;
use App\Models\SystemSetting;
use App\Models\Tool;
use App\Models\ToolUsageLog;
use App\Models\TypingResult;
use App\Models\User;
use App\Models\VideoProcessingJob;
use App\Services\Video\FfmpegProcessingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = $this->gatherMetrics();
        $tools = Tool::orderBy('sort_order')->get();
        $users = User::latest()->paginate(15);
        $auditLogs = AdminAuditLog::with('admin:id,name,email')->latest('created_at')->limit(20)->get();
        $settings = [
            'maintenance_mode' => SystemSetting::getValue('maintenance_mode', false),
            'max_upload_mb' => SystemSetting::getValue('max_upload_mb', 10),
            'site_tagline' => SystemSetting::getValue('site_tagline', ''),
            'video_max_upload_mb' => SystemSetting::getValue('video_max_upload_mb', config('video_tools.max_upload_mb', 100)),
            'video_rate_limit_per_min' => SystemSetting::getValue('video_rate_limit_per_min', config('video_tools.rate_limit_per_min', 15)),
            'youtube_api_configured' => ! empty(SystemSetting::getValue('youtube_api_key') ?: config('services.youtube.api_key')),
            'meta_api_configured' => ! empty(SystemSetting::getValue('meta_app_id') ?: config('services.instagram.app_id'))
                && ! empty(SystemSetting::getValue('meta_app_secret') ?: config('services.instagram.app_secret')),
        ];

        return view('admin.dashboard', compact('stats', 'tools', 'users', 'auditLogs', 'settings'));
    }

    public function liveTelemetry(): JsonResponse
    {
        return response()->json($this->gatherMetrics());
    }

    public function toggleTool(Request $request, Tool $tool): RedirectResponse
    {
        $tool->update(['is_active' => ! $tool->is_active]);

        $this->logAdminAction($request, 'tool.toggled', Tool::class, $tool->id, [
            'slug' => $tool->slug,
            'is_active' => $tool->is_active,
        ]);

        return back()->with('status', "{$tool->name} is now " . ($tool->is_active ? 'enabled' : 'disabled') . '.');
    }

    public function updateTool(Request $request, Tool $tool): RedirectResponse
    {
        $data = $request->validate([
            'rate_limit_per_min' => ['required', 'integer', 'min:1', 'max:1000'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $tool->update([
            'rate_limit_per_min' => $data['rate_limit_per_min'],
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $this->logAdminAction($request, 'tool.updated', Tool::class, $tool->id, $data);

        return back()->with('status', "Updated settings for {$tool->name}.");
    }

    public function toggleUserStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['admin' => 'You cannot suspend your own administrator account.']);
        }

        $newStatus = $user->status === 'active' ? 'suspended' : 'active';
        $user->forceFill(['status' => $newStatus])->save();

        $this->logAdminAction($request, 'user.status_changed', User::class, $user->id, [
            'email' => $user->email,
            'status' => $newStatus,
        ]);

        return back()->with('status', "User {$user->email} is now {$newStatus}.");
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['admin' => 'You cannot demote your own administrator account.']);
        }

        $data = $request->validate([
            'role' => ['required', 'in:user,moderator,admin'],
        ]);

        $user->forceFill(['role' => $data['role']])->save();

        $this->logAdminAction($request, 'user.role_changed', User::class, $user->id, [
            'email' => $user->email,
            'role' => $data['role'],
        ]);

        return back()->with('status', "Updated role for {$user->email} to {$data['role']}.");
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'max_upload_mb' => ['required', 'integer', 'min:1', 'max:50'],
            'site_tagline' => ['required', 'string', 'max:200'],
        ]);

        SystemSetting::setValue('maintenance_mode', $request->boolean('maintenance_mode'), 'boolean');
        SystemSetting::setValue('max_upload_mb', (int) $data['max_upload_mb'], 'integer');
        SystemSetting::setValue('site_tagline', $data['site_tagline'], 'string');

        $this->logAdminAction($request, 'settings.updated', null, null, [
            'maintenance_mode' => $request->boolean('maintenance_mode'),
            'max_upload_mb' => $data['max_upload_mb'],
        ]);

        return back()->with('status', 'System security & platform settings saved.');
    }

    public function updateVideoSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'video_max_upload_mb' => ['required', 'integer', 'min:5', 'max:1024'],
            'video_rate_limit_per_min' => ['required', 'integer', 'min:1', 'max:200'],
            'youtube_api_key' => ['nullable', 'string', 'max:255'],
            'meta_app_id' => ['nullable', 'string', 'max:120'],
            'meta_app_secret' => ['nullable', 'string', 'max:255'],
        ]);

        SystemSetting::setValue('video_max_upload_mb', (int) $data['video_max_upload_mb'], 'integer');
        SystemSetting::setValue('video_rate_limit_per_min', (int) $data['video_rate_limit_per_min'], 'integer');

        if (! empty($data['youtube_api_key'])) {
            SystemSetting::setValue('youtube_api_key', trim($data['youtube_api_key']), 'string');
        }
        if (! empty($data['meta_app_id'])) {
            SystemSetting::setValue('meta_app_id', trim($data['meta_app_id']), 'string');
        }
        if (! empty($data['meta_app_secret'])) {
            SystemSetting::setValue('meta_app_secret', trim($data['meta_app_secret']), 'string');
        }

        $this->logAdminAction($request, 'video_settings.updated', null, null, [
            'video_max_upload_mb' => $data['video_max_upload_mb'],
            'video_rate_limit_per_min' => $data['video_rate_limit_per_min'],
            'youtube_key_updated' => ! empty($data['youtube_api_key']),
            'meta_creds_updated' => ! empty($data['meta_app_id']) || ! empty($data['meta_app_secret']),
        ]);

        return back()->with('status', 'Video processing & platform API settings saved.');
    }

    public function cleanupVideoTemp(Request $request, FfmpegProcessingService $ffmpeg): RedirectResponse
    {
        $deleted = $ffmpeg->cleanupExpiredFiles();
        $this->logAdminAction($request, 'video_temp.cleaned', null, null, ['deleted_files' => $deleted]);

        return back()->with('status', "Cleaned {$deleted} expired temporary video file(s).");
    }

    private function gatherMetrics(): array
    {
        $totalUsers = User::count();
        $activeUsers5m = User::where('last_active_at', '>=', now()->subMinutes(5))->count();
        $suspendedUsers = User::where('status', 'suspended')->count();
        $runsToday = ToolUsageLog::where('created_at', '>=', now()->startOfDay())->count();
        $totalRuns = ToolUsageLog::count();
        $avgMs = (int) round(ToolUsageLog::where('created_at', '>=', now()->subDay())->avg('execution_ms') ?? 0);
        $seoAuditsCount = SeoAudit::count();
        $typingTestsCount = TypingResult::count();

        $recentActivity = ToolUsageLog::with(['tool:id,name,slug,category', 'user:id,name,email'])
            ->latest('created_at')
            ->limit(12)
            ->get()
            ->map(fn ($log) => [
                'id' => $log->id,
                'tool' => $log->tool?->name ?? 'Unknown',
                'category' => $log->tool?->category ?? '-',
                'user' => $log->user?->name ?? 'Guest',
                'status' => $log->status,
                'execution_ms' => $log->execution_ms,
                'time' => $log->created_at?->diffForHumans() ?? 'just now',
            ]);

        $categoryBreakdown = Tool::select('category', DB::raw('SUM(usage_count) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $videoJobsTotal = VideoProcessingJob::count();
        $videoJobsCompleted = VideoProcessingJob::where('status', 'completed')->count();
        $videoJobsFailed = VideoProcessingJob::where('status', 'failed')->count();
        $videoStorageBytes = app(FfmpegProcessingService::class)->storageUsageBytes();
        $recentVideoJobs = VideoProcessingJob::with('user:id,name,email')
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn ($j) => [
                'uuid' => $j->uuid,
                'platform' => $j->platform,
                'action' => $j->action,
                'status' => $j->status,
                'user' => $j->user?->name ?? 'Guest',
                'size_kb' => $j->output_size_bytes ? round($j->output_size_bytes / 1024, 1) : 0,
                'time' => $j->created_at?->diffForHumans() ?? 'just now',
            ]);

        $realtimeVisitors5m = 0;
        $viewsToday = 0;
        $totalViews = 0;
        $recentVisits = collect();
        $topSources = collect();
        $topPages = collect();
        $deviceBreakdown = collect();

        if (Schema::hasTable('page_visits')) {
            $realtimeVisitors5m = PageVisit::where('created_at', '>=', now()->subMinutes(5))
                ->distinct('session_id')
                ->count('session_id');
            $viewsToday = PageVisit::where('created_at', '>=', now()->startOfDay())->count();
            $totalViews = PageVisit::count();
            $recentVisits = PageVisit::latest('created_at')->orderByDesc('id')->limit(20)
                ->get(['id', 'path', 'device_type', 'referrer_host', 'created_at']);
            $topSources = PageVisit::select('referrer_host', DB::raw('COUNT(*) as views'))
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy('referrer_host')
                ->orderByDesc('views')
                ->limit(8)
                ->get();
            $topPages = PageVisit::select('path', DB::raw('COUNT(*) as views'))
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy('path')
                ->orderByDesc('views')
                ->limit(8)
                ->get();
            $deviceBreakdown = PageVisit::select('device_type', DB::raw('COUNT(*) as views'))
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy('device_type')
                ->orderByDesc('views')
                ->get();
        }

        return [
            'total_users' => $totalUsers,
            'active_users_5m' => $activeUsers5m,
            'realtime_visitors_5m' => $realtimeVisitors5m,
            'views_today' => $viewsToday,
            'total_views' => $totalViews,
            'recent_visits' => $recentVisits,
            'top_sources' => $topSources,
            'top_pages' => $topPages,
            'device_breakdown' => $deviceBreakdown,
            'suspended_users' => $suspendedUsers,
            'runs_today' => $runsToday,
            'total_runs' => $totalRuns,
            'avg_ms' => $avgMs,
            'seo_audits_count' => $seoAuditsCount,
            'typing_tests_count' => $typingTestsCount,
            'video_jobs_total' => $videoJobsTotal,
            'video_jobs_completed' => $videoJobsCompleted,
            'video_jobs_failed' => $videoJobsFailed,
            'video_storage_mb' => round($videoStorageBytes / 1048576, 2),
            'recent_video_jobs' => $recentVideoJobs,
            'recent_activity' => $recentActivity,
            'category_breakdown' => $categoryBreakdown,
            'server_time' => now()->format('H:i:s'),
        ];
    }

    private function logAdminAction(Request $request, string $action, ?string $targetType, ?int $targetId, array $details): void
    {
        AdminAuditLog::create([
            'admin_id' => $request->user()->id,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'details_json' => $details,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);
    }
}
