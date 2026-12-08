<?php

namespace App\Services\Workbook;

use Illuminate\Support\Facades\DB;

class IndicatorDetail
{
    public function __construct(private IndicatorList $list, private MasterCatalog $master) {}

    public function forNumber(int $number, bool $preview = false): array
    {
        $level = $number >= 11 ? 2 : config('workbook.assessment.level');
        $indicator = $this->master->indicator($this->list->assessmentQuery($preview, $level)->where('number', $number)->firstOrFail());
        $db = DB::connection($indicator->getConnectionName());
        $links = $db->table('indicator_initiative as link')
            ->leftJoin('initiatives as initiative', 'initiative.id', '=', 'link.initiative_id')
            ->where('link.indicator_id', $indicator->id)->where('link.in_current_source', true);
        if (! $preview) {
            $links->where('link.is_published', true)->where('initiative.is_published', true)
                ->where('link.mapping_status', '!=', 'unresolved')
                ->where('initiative.in_current_source', true)->whereNotNull('link.initiative_id');
        }
        $statusConfig = config('workbook.initiative_operating_statuses', []);
        $operatingStatuses = $statusConfig[config('workbook.assessment.level')][$indicator->evaluation_year] ?? [];
        $initiatives = $links->orderBy('link.id')->get([
            'link.source_id', 'link.role', 'link.source_record',
            'initiative.candidate_url', 'initiative.url_verified', 'initiative.source_id as canonical_source_id',
        ])->map(function ($link) use ($operatingStatuses, $indicator) {
            $source = $this->master->initiative($indicator, $link->source_id, json_decode($link->source_record, true, 512, JSON_THROW_ON_ERROR));
            // Only explicitly public fields; never pass cross-reference notes/provenance to the view.
            $record = ['source_id' => $link->source_id, 'role' => $source['role'] ?? $link->role, 'url' => null];
            // Use the canonical system identity, not its position or association ID.
            // A stable hash keeps aliases and future reordered lists the same colour.
            $palette = ['teal', 'blue', 'green', 'amber', 'violet', 'rose'];
            $identity = $link->canonical_source_id ?? $link->source_id;
            $record['colour_theme'] = $palette[hexdec(substr(hash('sha256', $identity), 0, 6)) % count($palette)];
            $status = $operatingStatuses[$link->canonical_source_id] ?? null;
            $record['operating_status'] = in_array($status, ['active', 'inactive'], true) ? $status : 'unconfirmed';
            foreach (['name_ms', 'description_ms', 'agency_ms', 'type_ms', 'scale_ms', 'platform_ms'] as $field) {
                $record[$field] = $source[$field] ?? null;
            }
            $url = $link->candidate_url;
            if ($link->url_verified && is_string($url) && filter_var($url, FILTER_VALIDATE_URL)
                && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['https', 'http'], true)
                && ! parse_url($url, PHP_URL_USER) && ! parse_url($url, PHP_URL_PASS)) {
                $record['url'] = $url;
            }

            return $record;
        });
        $blocks = $db->table('supporting_data as block')
            ->join('supporting_data_indicator as link', 'link.supporting_data_id', '=', 'block.id')
            ->where('link.indicator_id', $indicator->id)->where('block.in_current_source', true);
        if (! $preview) {
            $blocks->where('block.is_published', true);
        }
        $supporting = $blocks->orderBy('block.id')->get(['block.title_ms', 'block.title_en', 'block.cells'])
            ->map(function ($block) {
                $source = json_decode($block->cells, true, 512, JSON_THROW_ON_ERROR);
                $rows = [];
                $width = 0;
                foreach ($source as $row) {
                    $values = [];
                    foreach ($row as $cell) {
                        preg_match('/^([A-Z]+)/', $cell['cell'], $match);
                        $column = 0;
                        foreach (str_split($match[1]) as $letter) {
                            $column = $column * 26 + ord($letter) - 64;
                        }
                        $values[$column - 1] = $cell['value'];
                        $width = max($width, $column);
                    }
                    $rows[] = $values;
                }

                return ['title_ms' => $block->title_ms, 'title_en' => $block->title_en,
                    'rows' => array_map(fn ($row) => array_replace(array_fill(0, $width, null), $row), $rows)];
            });

        $secondaryDomains = $this->list->secondaryDomains($indicator);
        $domains = $secondaryDomains->push($indicator->primary_domain)->unique()->values();
        $related = $this->list->records($preview, $level)->where('id', '!=', $indicator->id)
            ->filter(fn ($record) => $domains->contains($record->primary_domain)
                || $this->list->secondaryDomains($record)->intersect($domains)->isNotEmpty())
            ->sortBy(fn ($record) => [$record->primary_domain === $indicator->primary_domain ? 0 : 1, $record->number])
            ->take(3)->values();

        return compact('indicator', 'initiatives', 'supporting', 'preview', 'related') + [
            'level' => $level,
            'secondaryDomains' => $secondaryDomains->reject(fn ($domain) => $domain === $indicator->primary_domain)->values(),
        ];
    }
}
