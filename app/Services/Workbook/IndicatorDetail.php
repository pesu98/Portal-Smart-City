<?php

namespace App\Services\Workbook;

use Illuminate\Support\Facades\DB;

class IndicatorDetail
{
    public function __construct(private IndicatorList $list) {}

    public function forNumber(int $number, bool $preview = false): array
    {
        $indicator = $this->list->assessmentQuery($preview)->where('number', $number)->firstOrFail();
        $db = DB::connection($indicator->getConnectionName());
        $links = $db->table('indicator_initiative as link')
            ->leftJoin('initiatives as initiative', 'initiative.id', '=', 'link.initiative_id')
            ->where('link.indicator_id', $indicator->id)->where('link.in_current_source', true);
        if (! $preview) {
            $links->where('link.is_published', true)->where('initiative.is_published', true)
                ->where('initiative.in_current_source', true)->whereNotNull('link.initiative_id');
        }
        $initiatives = $links->orderBy('link.id')->get([
            'link.source_id', 'link.role', 'link.source_record',
            'initiative.candidate_url', 'initiative.url_verified',
        ])->map(function ($link) {
            $source = json_decode($link->source_record, true, 512, JSON_THROW_ON_ERROR);
            // Only explicitly public fields; never pass cross-reference notes/provenance to the view.
            $record = ['source_id' => $link->source_id, 'role' => $link->role, 'url' => null];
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

        return compact('indicator', 'initiatives', 'supporting', 'preview') + [
            'level' => config('workbook.assessment.level'),
            'secondaryDomains' => $db->table('indicator_domains')->where('indicator_id', $indicator->id)->pluck('domain'),
        ];
    }
}
