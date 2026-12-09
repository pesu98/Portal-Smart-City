<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Achievement;
use App\Models\PortalPageSetting;
use App\Services\InitiativeCatalog;
use App\Services\PortalPageHeader;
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

        if (in_array($page, ['initiatives', 'achievements'], true)) {
            $data['pageHeaderImageUrl'] = PortalPageSetting::headerImageUrl($page);
        }

        if ($page === 'index' && config('initiative_catalog.source') === 'scip') {
            $data['visibleInitiativeSlugs'] = app(\App\Services\InitiativeCatalog::class)
                ->publicListing()
                ->pluck('slug')
                ->all();
        }

        if ($page === 'achievements') {
            $data['achievementRecords'] = Achievement::query()
                ->orderByDesc('is_featured')
                ->orderByDesc('achievement_year')
                ->orderByDesc('id')
                ->get();
        }

        if (config('workbook.sources.indicators') === 'workbook' && str_starts_with($page, 'smart-')) {
            // Domain pages show the combined published catalogue through Level 2
            // (Levels 1 and 2 indicators), so visitors do not have to switch tabs.
            $data['workbookList'] = app(IndicatorList::class)->forDomain(substr($page, 6), false, 2);
        }

        if ($page === 'initiatives' && config('initiative_catalog.source') === 'workbook'
            && config('workbook.sources.initiatives') === 'workbook') {
            $headers = app(PortalPageHeader::class);
            $data['featuredInitiativeCoverImageUrl'] = $headers->parkMaxCoverImageUrl();
            $data['workbookInitiatives'] = app(\App\Services\Workbook\InitiativeList::class)->records()
                ->map(function (array $initiative) use ($headers) {
                    $initiative['cover_image_url'] = ! empty($initiative['parkmax'])
                        ? $headers->parkMaxCoverImageUrl()
                        : null;

                    return $initiative;
                });
        }

        if ($page === 'initiatives' && config('initiative_catalog.source') === 'scip') {
            $data['scipMode'] = true;
            $catalog = app(InitiativeCatalog::class);
            $headers = app(PortalPageHeader::class);
            $data['featuredInitiativeCoverImageUrl'] = $headers->parkMaxCoverImageUrl();
            $data['scipInitiatives'] = $catalog->publicListing()->map(function (array $initiative) use ($headers) {
                $initiative['cover_image_url'] = $headers->initiativeCoverImageUrl($initiative);

                return $initiative;
            });
            $data['scipCategories'] = $catalog->categories();
            $data['initiativeSummary'] = $catalog->summary();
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
