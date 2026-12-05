<?php

namespace App\Services;

use App\Models\Tool;
use App\Models\ToolUsageLog;
use Illuminate\Http\Request;

class ToolTelemetryService
{
    public function record(
        Request $request,
        string $toolSlug,
        int $executionMs = 0,
        string $status = 'success',
        array $metadata = []
    ): void {
        $tool = $request->attributes->get('current_tool') ?? Tool::where('slug', $toolSlug)->first();
        if (! $tool) {
            return;
        }

        ToolUsageLog::create([
            'tool_id' => $tool->id,
            'user_id' => $request->user()?->id,
            'session_id' => $request->hasSession() ? $request->session()->getId() : null,
            'ip_hash' => hash('sha256', ($request->ip() ?? '0.0.0.0') . config('app.key')),
            'execution_ms' => max(0, $executionMs),
            'status' => $status,
            'metadata_json' => $metadata ?: null,
            'created_at' => now(),
        ]);

        if ($status === 'success') {
            $tool->increment('usage_count');
        }
    }
}
