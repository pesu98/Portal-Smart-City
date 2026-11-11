<?php

namespace App\Http\Controllers;

use App\Services\Workbook\IndicatorList;
use App\Services\Workbook\IndicatorDetail;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class WorkbookPreviewController extends Controller
{
    public function detail(int $number, IndicatorDetail $details): Response
    {
        return response()->view('pages.indicators.workbook', $details->forNumber($number, true))
            ->header('Cache-Control', 'private, no-store')->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function ratings(Request $request, RatingController $ratings): Response
    {
        return response()->view('pages.ratings.show', $ratings->pageData($request, true))
            ->header('Cache-Control', 'private, no-store')->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function indicators(string $domain, IndicatorList $list): Response
    {
        $data = $list->forDomain($domain, true);

        return response()->view('pages.smart-'.$domain, ['workbookList' => $data])
            ->header('Cache-Control', 'private, no-store')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
