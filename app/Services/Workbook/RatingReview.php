<?php

namespace App\Services\Workbook;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Internal review only. Never attach these fields to the public ratings response. */
class RatingReview
{
    public function __construct(private MasterCatalog $master) {}

    public function forRecords(Collection $records): Collection
    {
        $issues = DB::connection(config('workbook.connection'))->table('data_issues as issue')
            ->join('data_issue_indicator as link', 'link.data_issue_id', '=', 'issue.id')
            ->whereIn('link.indicator_id', $records->pluck('id'))
            ->orderBy('issue.id')->get(['link.indicator_id', 'issue.source_key', 'issue.priority', 'issue.status',
                'issue.title_ms', 'issue.details_ms', 'issue.suggestion_ms', 'issue.resolution'])->groupBy('indicator_id');

        return $records->mapWithKeys(fn ($record) => [$record->number => [
            'source_check' => $record->source_check_ms,
            'notes' => $this->master->indicatorMaster($record)['internal_notes_ms'] ?? $record->internal_notes_ms,
            'is_published' => $record->is_published,
            'can_publish' => $record->canPublish(),
            'issues' => $issues->get($record->id, collect()),
        ]]);
    }
}
