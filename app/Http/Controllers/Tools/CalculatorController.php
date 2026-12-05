<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Services\ToolTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalculatorController extends Controller
{
    public function showAge(): View
    {
        return view('tools.calc.age');
    }

    public function showEmi(): View
    {
        return view('tools.calc.emi');
    }

    public function showGst(): View
    {
        return view('tools.calc.gst');
    }

    public function showSip(): View
    {
        return view('tools.calc.sip');
    }

    public function showBmi(): View
    {
        return view('tools.calc.bmi');
    }

    public function showPercentage(): View
    {
        return view('tools.calc.percentage');
    }

    public function showUnits(): View
    {
        return view('tools.calc.units');
    }

    public function showSuite(): View
    {
        return view('tools.calc.suite');
    }

    public function logCalculation(Request $request, ToolTelemetryService $telemetry): JsonResponse
    {
        $data = $request->validate([
            'slug' => [
                'required',
                'in:calc-age,calc-emi,calc-gst,calc-sip,calc-bmi,calc-percentage,calc-units,calc-suite',
            ],
            'type' => ['required', 'string', 'max:40'],
        ]);

        $telemetry->record($request, $data['slug'], 2, 'success', ['type' => $data['type']]);

        return response()->json(['ok' => true]);
    }
}
