<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Services\ToolTelemetryService;
use App\Services\Typing\TypingTestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TypingToolController extends Controller
{
    public function showEnglish(TypingTestService $service): View
    {
        $passages = $service->getPassages('en');
        $leaderboard = $service->getLeaderboard('en', 10);

        return view('tools.typing.test', [
            'language' => 'en',
            'title' => 'English Typing Test',
            'subtitle' => 'Measure net WPM, accuracy, and keystroke consistency in real time.',
            'passages' => $passages,
            'leaderboard' => $leaderboard,
        ]);
    }

    public function showHindi(TypingTestService $service): View
    {
        $passages = $service->getPassages('hi');
        $leaderboard = $service->getLeaderboard('hi', 10);

        return view('tools.typing.test', [
            'language' => 'hi',
            'title' => 'Hindi Typing Test (हिन्दी टाइपिंग टेस्ट)',
            'subtitle' => 'Practice Devanagari Unicode Hindi typing with real-time WPM and accuracy.',
            'passages' => $passages,
            'leaderboard' => $leaderboard,
        ]);
    }

    public function showGame(): View
    {
        return view('tools.typing.game');
    }

    public function storeResult(
        Request $request,
        TypingTestService $service,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        $data = $request->validate([
            'language' => ['required', 'in:en,hi'],
            'mode' => ['required', 'string', 'max:30'],
            'wpm' => ['required', 'integer', 'min:0', 'max:350'],
            'raw_wpm' => ['required', 'integer', 'min:0', 'max:400'],
            'accuracy' => ['required', 'numeric', 'min:0', 'max:100'],
            'duration_sec' => ['required', 'integer', 'min:5', 'max:600'],
            'errors_count' => ['required', 'integer', 'min:0', 'max:2000'],
            'guest_name' => ['nullable', 'string', 'max:40'],
        ]);

        $result = $service->recordResult($request->user()?->id, $data);
        $slug = $data['language'] === 'hi' ? 'typing-hindi' : 'typing-english';
        $telemetry->record($request, $slug, 10, 'success', ['wpm' => $data['wpm'], 'accuracy' => $data['accuracy']]);

        return response()->json([
            'ok' => true,
            'result' => $result,
            'leaderboard' => $service->getLeaderboard($data['language'], 10),
        ]);
    }
}
