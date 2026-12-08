<?php

namespace App\Http\Controllers;

use App\Models\PortalInitiative;
use App\Services\InitiativeCatalog;
use Illuminate\View\View;

class InitiativesController extends Controller
{
    public function show(string $slug, InitiativeCatalog $catalog): View
    {
        abort_unless(config('initiative_catalog.source') === 'scip', 404);
        return $this->renderDetail($slug, $catalog);
    }

    /** Render the public initiative page for an authenticated Admin preview. */
    public function preview(PortalInitiative $initiative, InitiativeCatalog $catalog): View
    {
        abort_unless(config('initiative_catalog.source') === 'scip', 404);

        return $this->renderDetail($initiative->slug, $catalog, true);
    }

    private function renderDetail(string $slug, InitiativeCatalog $catalog, bool $includeDrafts = false): View
    {
        $initiative = $catalog->findDetail($slug, $includeDrafts);
        abort_if($initiative === null, 404);

        $initiative['domain_slug'] = config('initiative_catalog.domain_slugs.'.$initiative['kategori_kod']);
        $initiative['maklumat_awam'] = config('initiative_sources.'.$initiative['id'], []);
        $initiative['download_links'] = $initiative['download_links'] ?? [];
        if (empty($initiative['admin_managed']) && (empty($initiative['catalog_override']) || empty($initiative['images']))) {
            $initiative['images'] = collect($initiative['gambar_bukti'])->map(function ($caption, $index) use ($initiative) {
                $path = 'images/inisiatif/'.$initiative['id'].'-'.($index + 1).'.jpg';
                return file_exists(public_path($path)) ? ['path' => $path, 'caption' => $caption] : null;
            })->filter()->values()->all();
        }
        $indicatorReferences = preg_replace('/\([^)]*\)/u', '', $initiative['kaitan_indikator'] ?? '');
        preg_match_all('/\b(?:Ind|Indicator|Indikator)\s*(\d+(?:\s*,\s*\d+)*)/iu', $indicatorReferences, $matches);
        $indicatorNumbers = collect($matches[1] ?? [])->flatMap(fn (string $group) => preg_split('/\s*,\s*/', $group))
            ->map(fn (string $number) => (int) $number)->unique()->values();
        $levelOneIndicators = config('workbook_indicators.records', []);
        $levelTwoIndicators = config('workbook_level2.indicators', []);
        $initiative['related_indicators'] = $indicatorNumbers->map(function (int $number) use ($levelOneIndicators, $levelTwoIndicators) {
            $master = $number >= 11 ? ($levelTwoIndicators[$number] ?? null) : ($levelOneIndicators[$number] ?? null);
            if (! $master || empty($master['name_en'])) {
                return null;
            }

            return [
                'number' => $number,
                'code' => 'IND-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'name' => $master['name_en'],
            ];
        })->filter()->values()->all();
        $relatedInitiatives = $catalog->all()
            ->filter(fn (array $candidate) => $candidate['id'] !== $initiative['id'] && $candidate['kategori_kod'] === $initiative['kategori_kod'])
            ->sortBy('susunan')
            ->take(3)
            ->map(function (array $candidate) {
                $candidate['detail_url'] = $candidate['paparan'] === 'butiran_penuh'
                    ? route('initiatives.show', ['slug' => $candidate['slug']])
                    : route('initiatives', ['initiative' => $candidate['id']]);
                return $candidate;
            })
            ->values();

        $view = 'pages.initiatives.'.$slug;

        return view(view()->exists($view) ? $view : 'pages.initiative-detail', compact('initiative', 'relatedInitiatives'));
    }
}
