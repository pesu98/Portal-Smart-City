<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Services\Workbook\IndicatorList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function show(string $page): View
    {
        abort_if($page === 'dashboard' && ! config('portal.dashboard_enabled'), 404);

        $data = $page === 'index'
            ? ['latestNews' => News::orderByDesc('news_date')->orderByDesc('id')->limit(4)->get()]
            : [];

        if (config('workbook.sources.indicators') === 'workbook' && str_starts_with($page, 'smart-')) {
            $selectedLevel = request()->query('level', '1');
            abort_unless(is_string($selectedLevel) && in_array($selectedLevel, ['1', '2'], true), 404);
            $data['workbookList'] = app(IndicatorList::class)->forDomain(substr($page, 6), false, (int) $selectedLevel);
        }

        if ($page === 'initiatives' && config('initiative_catalog.source') === 'workbook'
            && config('workbook.sources.initiatives') === 'workbook') {
            $data['workbookInitiatives'] = app(\App\Services\Workbook\InitiativeList::class)->records();
        }

        if ($page === 'initiatives' && config('initiative_catalog.source') === 'scip') {
            $data['scipMode'] = true;
            $data['scipInitiatives'] = app(\App\Services\InitiativeCatalog::class)->all();
            $data['scipCategories'] = app(\App\Services\InitiativeCatalog::class)->categories();
            $data['initiativeSummary'] = app(\App\Services\InitiativeCatalog::class)->summary();
        }

        return view('pages.'.$page, $data);
    }

    public function legacy(Request $request, string $page): RedirectResponse
    {
        abort_if($page === 'dashboard' && ! config('portal.dashboard_enabled'), 404);

        $url = route($page === 'index' ? 'home' : $page);
        if ($request->getQueryString()) {
            $url .= '?'.$request->getQueryString();
        }

        return redirect()->to($url);
    }

    public function domain(Request $request): RedirectResponse
    {
        $key = $request->query('domain');
        $domains = ['governance', 'economy', 'living', 'people', 'mobility', 'environment', 'infrastructure'];

        return redirect()->route(is_string($key) && in_array($key, $domains, true) ? 'smart-'.$key : 'domains');
    }
}
