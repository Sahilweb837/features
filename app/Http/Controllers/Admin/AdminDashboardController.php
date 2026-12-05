<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\SeoAudit;
use App\Models\SystemSetting;
use App\Models\Tool;
use App\Models\ToolUsageLog;
use App\Models\TypingResult;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        return [
            'total_users' => $totalUsers,
            'active_users_5m' => $activeUsers5m,
            'suspended_users' => $suspendedUsers,
            'runs_today' => $runsToday,
            'total_runs' => $totalRuns,
            'avg_ms' => $avgMs,
            'seo_audits_count' => $seoAuditsCount,
            'typing_tests_count' => $typingTestsCount,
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
