<?php

namespace App\Services\Workbook;

use Illuminate\Support\Facades\DB;

class PublishAssessment
{
    public function run(bool $dryRun = false): array
    {
        $db = DB::connection('workbook_staging');

        return $db->transaction(function () use ($db, $dryRun) {
            $records = app(IndicatorList::class)->assessmentQuery(true)->orderBy('number')->get();
            $eligible = $records->filter(fn ($record) => $record->canPublish());
            $blocked = $records->reject(fn ($record) => $record->canPublish())->map(fn ($record) => [
                'number' => $record->number,
                'reason' => $record->hasOpenHighIssue() ? 'Open High-priority issue' : 'Missing data or unresolved association',
            ])->values()->all();
            $links = $db->table('indicator_initiative')->whereIn('indicator_id', $eligible->modelKeys())
                ->where('in_current_source', true)->where('mapping_status', '!=', 'unresolved')
                ->whereIn('initiative_id', function ($query) use ($records) {
                    $query->select('id')->from('initiatives')->where('in_current_source', true)
                        ->whereIn('rating_level_id', $records->pluck('rating_level_id'))
                        ->where('evaluation_year', config('workbook.assessment.year'));
                })->get();
            $support = $db->table('supporting_data')->where('in_current_source', true)
                ->whereIn('rating_level_id', $records->pluck('rating_level_id'))
                ->where('evaluation_year', config('workbook.assessment.year'))
                ->whereIn('id', function ($query) use ($eligible) {
                    $query->select('supporting_data_id')->from('supporting_data_indicator')->whereIn('indicator_id', $eligible->modelKeys());
                })->get();
            $ids = [
                'indicators' => $eligible->modelKeys(),
                'indicator_initiative' => $links->pluck('id')->all(),
                'initiatives' => $links->pluck('initiative_id')->unique()->values()->all(),
                'supporting_data' => $support->pluck('id')->all(),
            ];
            $before = [];
            foreach ($ids as $table => $keys) {
                $before[$table] = $db->table($table)->whereIn('id', $keys)->pluck('is_published', 'id')->all();
            }
            if (! $dryRun) {
                foreach ($eligible as $record) {
                    $record->is_published = true;
                    $record->save();
                }
                foreach (array_diff_key($ids, ['indicators' => true]) as $table => $keys) {
                    $db->table($table)->whereIn('id', $keys)->update(['is_published' => true]);
                }
            }

            return ['dry_run' => $dryRun, 'level' => config('workbook.assessment.level'),
                'year' => config('workbook.assessment.year'), 'eligible' => $eligible->pluck('number')->values()->all(),
                'blocked' => $blocked, 'counts' => array_map('count', $ids), 'previous_publication_flags' => $before];
        });
    }
}
