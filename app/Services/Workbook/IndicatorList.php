<?php

namespace App\Services\Workbook;

use App\Models\Workbook\Indicator;
use Illuminate\Database\Eloquent\Builder;

class IndicatorList
{
    public function __construct(private MasterCatalog $master) {}

    public function records(bool $preview = false, ?int $level = null): \Illuminate\Support\Collection
    {
        return $this->assessmentQuery($preview, $level)->orderBy('number')->get()
            ->map(fn ($record) => $this->master->indicator($record));
    }

    public function secondaryDomains(Indicator $record): \Illuminate\Support\Collection
    {
        $master = $this->master->indicatorMaster($record);

        return array_key_exists('secondary_domains', $master)
            ? collect($master['secondary_domains'])
            : \Illuminate\Support\Facades\DB::connection($record->getConnectionName())->table('indicator_domains')->where('indicator_id', $record->id)->pluck('domain');
    }

    public function forDomain(string $domain, bool $preview = false, ?int $level = null): array
    {
        abort_unless(in_array($domain, WorkbookPayload::DOMAINS, true), 404);

        $level ??= config('workbook.assessment.level');
        $records = $this->catalogue($preview, $level)->where('primary_domain', $domain)->values();

        return [
            'records' => $records,
            'categories' => $records->pluck('iso_category')->filter()->unique()->values(),
            'preview' => $preview,
            'domain' => $domain,
            'domains' => WorkbookPayload::DOMAINS,
            'level' => $level,
            'year' => config('workbook.assessment.year'),
        ];
    }

    public function catalogue(bool $preview, int $level): \Illuminate\Support\Collection
    {
        $records = $this->records($preview, $level);
        if ($level !== 2 || $preview) { return $records; }
        // Show a metadata-only slot for held measurements; never release their values.
        $held = $this->assessmentQuery(true, $level)->whereNotIn('id', $records->pluck('id'))->get();
        foreach ($held as $record) {
            $master = $this->master->indicator($record);
            $placeholder = new Indicator;
            foreach (['number', 'name_en', 'name_ms', 'primary_domain', 'iso_category', 'meaning_ms', 'evaluation_year'] as $field) {
                $placeholder->setAttribute($field, $master->$field);
            }
            $placeholder->setAttribute('verification_status', 'data_pending');
            $placeholder->setAttribute('detail_withheld', true);
            $records->push($placeholder);
        }
        return $records->sortBy('number')->values();
    }

    public function assessmentQuery(bool $preview = false, ?int $level = null): Builder
    {
        $level ??= config('workbook.assessment.level');
        abort_unless(in_array($level, [1, 2], true), 404);
        $query = Indicator::query()
            ->where('evaluation_year', config('workbook.assessment.year'))
            ->whereIn('number', $level === 2 ? range(1, 35) : config('workbook.assessment.numbers'))
            ->whereIn('rating_level_id', function ($query) use ($level) {
                $query->select('id')->from('rating_levels')->where('number', '<=', $level);
            })->where('in_current_source', true);

        if (! $preview) {
            $query->published();
        }

        return $query;
    }
}
