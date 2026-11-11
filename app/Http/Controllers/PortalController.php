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
            $data['workbookList'] = app(IndicatorList::class)->forDomain(substr($page, 6));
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
