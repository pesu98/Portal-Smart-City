<?php

namespace App\Services\Workbook;

use App\Models\Workbook\Indicator;
use Illuminate\Database\Eloquent\Builder;

class IndicatorList
{
    public function forDomain(string $domain, bool $preview = false): array
    {
        abort_unless(in_array($domain, WorkbookPayload::DOMAINS, true), 404);

        $records = $this->assessmentQuery($preview)->where('primary_domain', $domain)->orderBy('number')->get();

        return [
            'records' => $records,
            'categories' => $records->pluck('iso_category')->filter()->unique()->values(),
            'preview' => $preview,
            'domain' => $domain,
            'domains' => WorkbookPayload::DOMAINS,
            'level' => config('workbook.assessment.level'),
            'year' => config('workbook.assessment.year'),
        ];
    }

    public function assessmentQuery(bool $preview = false): Builder
    {
        $query = Indicator::query()
            ->where('evaluation_year', config('workbook.assessment.year'))
            ->whereIn('number', config('workbook.assessment.numbers'))
            ->whereIn('rating_level_id', function ($query) {
                $query->select('id')->from('rating_levels')->where('number', config('workbook.assessment.level'));
            })->where('in_current_source', true);

        if (! $preview) {
            $query->published();
        }

        return $query;
    }
}
