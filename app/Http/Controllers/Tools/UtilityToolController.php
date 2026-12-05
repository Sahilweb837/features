<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Services\ToolTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UtilityToolController extends Controller
{
    public function showQr(): View
    {
        return view('tools.utility.qr');
    }

    public function showJson(): View
    {
        return view('tools.utility.json');
    }

    public function showPassword(): View
    {
        return view('tools.utility.password');
    }

    public function generateHashes(Request $request, ToolTelemetryService $telemetry): JsonResponse
    {
        $data = $request->validate([
            'input' => ['required', 'string', 'max:2000'],
        ]);

        $text = $data['input'];
        $telemetry->record($request, 'password-hash', 5, 'success');

        return response()->json([
            'ok' => true,
            'hashes' => [
                'md5' => md5($text),
                'sha1' => sha1($text),
                'sha256' => hash('sha256', $text),
                'sha512' => hash('sha512', $text),
                'bcrypt' => Hash::make($text),
            ],
        ]);
    }

    public function showWords(): View
    {
        return view('tools.utility.words');
    }

    public function showBase64(): View
    {
        return view('tools.utility.base64');
    }

    public function showLorem(): View
    {
        return view('tools.utility.lorem');
    }

    public function showCaseConverter(): View
    {
        return view('tools.utility.case-converter');
    }

    public function showCsvViewer(): View
    {
        return view('tools.data.csv');
    }

    public function showAlarm(): View
    {
        return view('tools.utility.alarm');
    }
}
