<?php

namespace App\Services;

use App\Models\PortalInitiative;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class InitiativeCatalog
{
    public function all(bool $includeDrafts = false): Collection
    {
        $path = config('initiative_catalog.data_file');
        abort_unless(is_file($path), 500, 'The SCIP initiative catalogue has not been imported.');

        $static = Cache::remember('scip.initiatives.'.filemtime($path), 60, fn () => json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR)['initiatives']);

        $managed = PortalInitiative::query()->orderBy('sort_order')->orderBy('id')->get()->map(function (PortalInitiative $item) {
            $category = [
                'SG' => ['Smart Government', 'Smart Governance', 'governance'],
                'SE' => ['Smart Economy', 'Smart Economy', 'economy'],
                'SP' => ['Smart People', 'Smart People', 'people'],
                'SL' => ['Smart Living', 'Smart Living', 'living'],
                'SM' => ['Smart Mobility', 'Smart Mobility', 'mobility'],
                'SEnv' => ['Smart Environment', 'Smart Environment', 'environment'],
                'SD' => ['Smart Infrastructure', 'Smart Infrastructure', 'infrastructure'],
            ][$item->category_code];

            return [
                'id' => 'ADM-'.$item->id,
                'portal_initiative_id' => $item->id,
                'slug' => $item->slug,
                'nama' => $item->name,
                'kategori_kod' => $item->category_code,
                'kategori' => $category[0],
                'kategori_penarafan' => $category[1],
                'domain_slug' => $category[2],
                'tema' => $item->theme,
                'fasa' => $item->phase,
                'status' => $item->status,
                'publication_status' => $item->publication_status ?? 'published',
                'status_kod' => [
                    'Telah dilaksanakan' => 'selesai',
                    'Sedang dilaksanakan' => 'dalam_pelaksanaan',
                    'Belum dilaksanakan' => 'belum_bermula',
                ][$item->status],
                'tahun_siap' => $item->completion_year,
                'jabatan' => $item->lead_department,
                'ringkasan' => $item->summary,
                'keterangan' => $item->overview,
                'ciri_utama' => $item->features ?? [],
                'objectives' => $item->objectives ?? [],
                'butiran_tambahan' => collect($item->statistics ?? [])->map(fn ($row) => [
                    'label' => $row['label'],
                    'value' => trim($row['value'].' '.($row['unit'] ?? '')),
                ])->all(),
                'komponen' => [],
                'pautan_url' => $item->public_url,
                'pautan_akses' => $item->link_access,
                'kaitan_indikator' => $item->related_indicators,
                'paparan' => 'butiran_penuh',
                'susunan' => 1000 + $item->sort_order + $item->id,
                'gambar_bukti' => [],
                'images' => $item->image_path ? [[
                    'path' => 'storage/'.$item->image_path,
                    'caption' => $item->image_caption ?: $item->name,
                ]] : [],
                'header_image' => $item->header_image_path ? 'storage/'.$item->header_image_path : null,
                'download_links' => [],
                'admin_managed' => true,
            ];
        });

        $managedBySlug = $managed->keyBy('slug');
        $catalogue = collect($static)->map(function (array $record) use ($managedBySlug, $includeDrafts): ?array {
            $override = $managedBySlug->get($record['slug']);
            if (! $override) {
                return array_merge(['publication_status' => 'published'], $record);
            }

            // A saved draft replaces the public catalogue entry until it is
            // published. Admin previews opt in to seeing draft records.
            if (! $includeDrafts && ($override['publication_status'] ?? 'published') !== 'published') {
                return null;
            }

            // Keep catalogue identity and any existing public imagery/source
            // metadata while allowing Admin-managed fields to override content.
            return array_replace($record, $override, [
                'id' => $record['id'],
                'susunan' => $record['susunan'] ?? $override['susunan'],
                'images' => ! empty($override['images']) ? $override['images'] : ($record['images'] ?? []),
                'header_image' => $override['header_image'] ?? ($record['header_image'] ?? null),
                'gambar_bukti' => $record['gambar_bukti'] ?? [],
                'admin_managed' => false,
                'catalog_override' => true,
                'portal_initiative_id' => $override['portal_initiative_id'],
            ]);
        })->filter()->values();

        $catalogueSlugs = collect($static)->pluck('slug')->all();
        $standaloneManaged = $managed->reject(fn (array $item) => in_array($item['slug'], $catalogueSlugs, true));
        if (! $includeDrafts) {
            $standaloneManaged = $standaloneManaged->where('publication_status', 'published');
        }

        return $catalogue->concat($standaloneManaged)->values();
    }

    /**
     * Records suitable for the public initiatives listing. Static catalogue
     * entries marked as list-only have no detail content yet, so keep them in
     * the source catalogue but do not show them as empty public cards.
     */
    public function publicListing(): Collection
    {
        return $this->all()->filter(fn (array $initiative) =>
            ($initiative['publication_status'] ?? 'published') === 'published'
            && (
            ($initiative['admin_managed'] ?? false)
            || ($initiative['paparan'] ?? null) === 'butiran_penuh'
            )
        )->values();
    }

    /** Records visible to Admin, including drafts for editing and preview. */
    public function adminListing(): Collection
    {
        return $this->all(true)->filter(fn (array $initiative) =>
            ($initiative['admin_managed'] ?? false)
            || ($initiative['paparan'] ?? null) === 'butiran_penuh'
        )->values();
    }

    public function categories(): Collection
    {
        $path = config('initiative_catalog.data_file');
        abort_unless(is_file($path), 500, 'The SCIP initiative catalogue has not been imported.');

        return collect(Cache::remember('scip.categories.'.filemtime($path), 60, fn () => json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR)['categories']));
    }

    public function summary(): array
    {
        $records = $this->all();
        $statusCounts = $records->countBy('status');
        return [
            'total' => $records->count(),
            'detailed_total' => $records->filter(fn (array $record) =>
                ($record['admin_managed'] ?? false)
                || ($record['paparan'] ?? null) === 'butiran_penuh'
            )->count(),
            'completed' => $statusCounts->get('Telah dilaksanakan', 0),
            'ongoing' => $statusCounts->get('Sedang dilaksanakan', 0),
            'not_started' => $statusCounts->get('Belum dilaksanakan', 0),
            'completion_rate' => $records->isEmpty() ? 0 : round($statusCounts->get('Telah dilaksanakan', 0) / $records->count() * 100, 1),
            'by_category' => $records->countBy('kategori_kod')->all(),
        ];
    }

    public function findDetail(string $slug, bool $includeDrafts = false): ?array
    {
        return $this->all($includeDrafts)->first(fn (array $initiative) => $initiative['slug'] === $slug && $initiative['paparan'] === 'butiran_penuh');
    }
}
