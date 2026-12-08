<?php

namespace App\Services\Workbook;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InitiativeList
{
    public function __construct(private IndicatorList $indicators, private MasterCatalog $master) {}

    public function records(?int $level = null): Collection
    {
        $level ??= config('workbook_level2.metadata.confirmed_level') === 2 ? 2 : config('workbook.assessment.level');
        $indicators = $this->indicators->records(false, $level)->keyBy('id');
        $db = DB::connection(config('workbook.connection'));
        $links = $db->table('indicator_initiative as link')
            ->join('initiatives as initiative', 'initiative.id', '=', 'link.initiative_id')
            ->whereIn('link.indicator_id', $indicators->keys())
            ->where('link.is_published', true)->where('link.in_current_source', true)
            ->where('link.mapping_status', '!=', 'unresolved')
            ->where('initiative.is_published', true)->where('initiative.in_current_source', true)
            ->where('initiative.evaluation_year', config('workbook.assessment.year'))
            ->whereIn('initiative.rating_level_id', $indicators->pluck('rating_level_id'))
            ->orderBy('link.id')->get(['link.*']);
        $systems = $db->table('initiatives')->whereIn('id', $links->pluck('initiative_id'))->get()->keyBy('id');
        $masters = config('workbook_initiatives.records', []);
        $statuses = config('workbook.initiative_operating_statuses', []);

        return $links->groupBy('initiative_id')->map(function ($associations, $id) use ($systems, $masters, $indicators, $statuses) {
            $system = $systems[$id];
            $first = $indicators[$associations->first()->indicator_id];
            $source = $this->master->matches($first, 'initiatives') ? ($masters[$system->source_id] ?? (array) $system) : (array) $system;
            $status = $statuses[config('workbook.assessment.level')][$system->evaluation_year][$system->source_id] ?? 'unconfirmed';
            $numbers = $associations->map(fn ($link) => $indicators[$link->indicator_id]->number)->unique()->values();

            // Group only explicit canonical IDs. Every original association remains in config/DB.
            return [
                'source_id' => $system->source_id, 'domain' => $source['domain'],
                'name' => $system->name_en ?: $source['name_ms'],
                'description' => $system->description_en ?: $source['description_ms'],
                'year' => $system->evaluation_year,
                'status' => in_array($status, ['active', 'inactive'], true) ? $status : 'unconfirmed',
                'indicator_numbers' => $numbers->all(),
                'association_ids' => $associations->pluck('source_id')->all(),
                'url' => $system->source_id === '8.1' && $this->master->matches($first, 'initiatives')
                    ? route('parkmax') : route('indicators.show', ['number' => $numbers->first()]),
                'parkmax' => $system->source_id === '8.1' && $this->master->matches($first, 'initiatives'),
            ];
        })->values();
    }
}
