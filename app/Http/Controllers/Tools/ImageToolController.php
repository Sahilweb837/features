<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Services\Image\ImageProcessingService;
use App\Services\ToolTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImageToolController extends Controller
{
    public function showCompress(): View
    {
        $maxMb = SystemSetting::getValue('max_upload_mb', 10);
        return view('tools.image.compress', compact('maxMb'));
    }

    public function showBatch(): View
    {
        return view('tools.image.batch');
    }

    public function showPdfImages(): View
    {
        return view('tools.pdf.images');
    }

    public function showPdfText(): View
    {
        return view('tools.pdf.text');
    }

    public function runCompress(
        Request $request,
        ImageProcessingService $service,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        $maxKb = SystemSetting::getValue('max_upload_mb', 10) * 1024;
        $data = $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
            'quality' => ['required', 'integer', 'min:10', 'max:100'],
        ]);

        $start = microtime(true);
        try {
            $result = $service->compress($request->file('image'), (int) $data['quality']);
            $telemetry->record($request, 'image-compress', (int) round((microtime(true) - $start) * 1000), 'success', [
                'saved_percent' => $result['saved_percent'],
            ]);
            return response()->json(['ok' => true, 'result' => $result]);
        } catch (\Throwable $e) {
            $telemetry->record($request, 'image-compress', 0, 'failed', ['error' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function showReduce(): View
    {
        $maxMb = SystemSetting::getValue('max_upload_mb', 10);
        return view('tools.image.reduce', compact('maxMb'));
    }

    public function runReduce(
        Request $request,
        ImageProcessingService $service,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        $maxKb = SystemSetting::getValue('max_upload_mb', 10) * 1024;
        $data = $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
            'target_kb' => ['required', 'integer', 'min:5', 'max:5000'],
        ]);

        $start = microtime(true);
        try {
            $result = $service->reduceToTargetKb($request->file('image'), (int) $data['target_kb']);
            $telemetry->record($request, 'image-reduce-kb', (int) round((microtime(true) - $start) * 1000), 'success', [
                'target_kb' => $data['target_kb'],
                'new_kb' => $result['new_kb'],
            ]);
            return response()->json(['ok' => true, 'result' => $result]);
        } catch (\Throwable $e) {
            $telemetry->record($request, 'image-reduce-kb', 0, 'failed', ['error' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function showConvert(): View
    {
        $maxMb = SystemSetting::getValue('max_upload_mb', 10);
        return view('tools.image.convert', compact('maxMb'));
    }

    public function runConvert(
        Request $request,
        ImageProcessingService $service,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        $maxKb = SystemSetting::getValue('max_upload_mb', 10) * 1024;
        $data = $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
            'format' => ['required', 'in:jpg,png,webp'],
            'quality' => ['nullable', 'integer', 'min:10', 'max:100'],
        ]);

        $start = microtime(true);
        try {
            $result = $service->convert($request->file('image'), $data['format'], (int) ($data['quality'] ?? 85));
            $telemetry->record($request, 'image-convert', (int) round((microtime(true) - $start) * 1000), 'success', [
                'format' => $data['format'],
            ]);
            return response()->json(['ok' => true, 'result' => $result]);
        } catch (\Throwable $e) {
            $telemetry->record($request, 'image-convert', 0, 'failed', ['error' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function download(string $filename): StreamedResponse
    {
        if (! preg_match('/^[0-9a-f\-]{36}\.(jpg|png|webp)$/i', $filename)) {
            abort(404);
        }

        $path = 'processed/' . $filename;
        if (! Storage::disk('local')->exists($path)) {
            abort(404, 'Processed file has expired. Please process your image again.');
        }

        return Storage::disk('local')->download($path, 'toolswallet-' . $filename);
    }
}
