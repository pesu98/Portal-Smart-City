<?php

namespace App\Services;

use App\Models\PortalPageSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortalPageHeader
{
    /**
     * Header choices shown in Admin. Initiative and indicator keys stay short
     * enough for portal_page_settings.page_key while remaining stable per page.
     */
    public function pageGroups(): array
    {
        $portalPages = config('page_headers.pages', []);
        foreach (['parkmax', 'intelligent-traffic-light', 'indicator-details'] as $hiddenPageKey) {
            unset($portalPages[$hiddenPageKey]);
        }

        $initiativePages = [];
        foreach (app(InitiativeCatalog::class)->adminListing() as $initiative) {
            $key = $this->initiativePageKey($initiative['id']);
            $hasExistingHeader = filled($initiative['header_image'] ?? null);
            $initiativePages[$key] = [
                'label' => $initiative['nama'],
                'description' => 'Initiative detail - '.$initiative['slug'],
                'fallback_header_image_url' => $hasExistingHeader ? asset($initiative['header_image']) : null,
                'fallback_header_label' => $hasExistingHeader ? 'Using the image already set for this initiative' : 'Using the default page background',
                'reset_label' => $hasExistingHeader ? 'Use initiative image' : 'Use default background',
            ];
        }

        $indicatorRecords = collect(config('workbook_indicators.records', []))
            ->concat(config('workbook_level2.indicators', []))
            ->filter(fn (array $record) => isset($record['number']))
            ->keyBy('number')
            ->sortKeys();
        $indicatorPages = [];
        foreach ($indicatorRecords as $number => $record) {
            $number = (int) $number;
            $code = 'IND-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $indicatorPages[$this->indicatorPageKey($number)] = [
                'label' => $code.' - '.($record['name_en'] ?? $record['name_ms'] ?? 'Indicator '.$number),
                'description' => 'Level '.($number <= 10 ? '1' : '2').' indicator detail',
                'fallback_header_key' => 'indicator-details',
                'fallback_header_label' => 'Using the shared indicator header, if configured',
                'reset_label' => 'Use shared indicator header',
            ];
        }

        return [
            'Portal pages' => $portalPages,
            'Initiative detail pages' => $initiativePages,
            'Indicator detail pages' => $indicatorPages,
        ];
    }

    public function allPages(): array
    {
        $pages = [];
        foreach ($this->pageGroups() as $group) {
            $pages += $group;
        }

        return $pages;
    }

    public function imageFor(Request $request): ?string
    {
        $routeName = $request->route()?->getName();

        if ($routeName === 'initiatives.show' || $routeName === 'admin.initiatives.preview') {
            $initiativeRouteValue = $request->route('slug') ?? $request->route('initiative');
            $slug = is_object($initiativeRouteValue) ? ($initiativeRouteValue->slug ?? null) : $initiativeRouteValue;
            $initiative = is_string($slug) ? app(InitiativeCatalog::class)->findDetail($slug, true) : null;

            return $initiative
                ? PortalPageSetting::headerImageUrl($this->initiativePageKey($initiative['id']))
                : null;
        }

        if ($routeName === 'indicators.show' || $routeName === 'admin.workbook.indicator') {
            $number = filter_var($request->route('number'), FILTER_VALIDATE_INT);
            if ($number !== false && $number !== null) {
                $specificImage = PortalPageSetting::headerImageUrl($this->indicatorPageKey((int) $number));
                if ($specificImage) {
                    return $specificImage;
                }
            }

            return PortalPageSetting::headerImageUrl('indicator-details');
        }

        $routeMap = config('page_headers.route_map', []);
        $pageKey = is_string($routeName) ? ($routeMap[$routeName] ?? null) : null;

        return $pageKey ? PortalPageSetting::headerImageUrl($pageKey) : null;
    }

    private function initiativePageKey(string $initiativeId): string
    {
        return 'initiative-'.Str::slug($initiativeId);
    }

    private function indicatorPageKey(int $number): string
    {
        return 'indicator-'.$number;
    }
}
