<?php

namespace App\Http\Controllers;

use App\Services\Workbook\IndicatorDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WorkbookIndicatorController extends Controller
{
    public function show(int $number, IndicatorDetail $details): View
    {
        abort_unless(config('workbook.sources.indicator_details') === 'workbook', 404);

        return view('pages.indicators.workbook', $details->forNumber($number));
    }

    public function trafficLight(): View|RedirectResponse
    {
        if (config('workbook.sources.indicator_details') === 'workbook') {
            return redirect()->route('indicators.show', ['number' => 9]);
        }

        return view('pages.intelligent-traffic-light');
    }
}
