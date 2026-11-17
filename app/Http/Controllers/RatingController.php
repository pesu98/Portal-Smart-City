<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class RatingController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.ratings.show', $this->pageData($request));
    }

    public function pageData(Request $request, bool $preview = false): array
    {
        $levels = config('ratings.levels');
        $query = $request->query();
        $selected = array_key_exists('level', $query) ? $query['level'] : '1';
        abort_unless(is_string($selected) && in_array($selected, ['1', '2', '3', '4'], true), 404);
        $selectedLevel = (int) $selected;
        $panels = [];
        $workbookMode = $preview || config('workbook.sources.ratings') === 'workbook';
        $hasLevelTwo = $workbookMode && config('workbook_level2.metadata.confirmed_level') === 2
            && app(\App\Services\Workbook\IndicatorList::class)->assessmentQuery(true, 2)->whereBetween('number', [11, 35])->exists();
        $ratingsRoute = $preview ? 'admin.workbook.ratings' : 'ratings.index';
        foreach ($levels as $level => $rating) {
            $requirements = config('rating_requirements.levels.'.$level);
            if ($workbookMode && ($level === config('workbook.assessment.level') || ($level === 2 && $hasLevelTwo))) {
                $records = app(\App\Services\Workbook\IndicatorList::class)->catalogue($preview, $level);
                $measuredCount = $records->filter(fn ($record) => $record->measurementValue() !== null)->count();
                $levels[$level]['status'] = $measuredCount > 0 ? 'Measurements available' : 'Data pending';
                $rating = $levels[$level];
                $panels[$level] = compact('level', 'rating', 'requirements') + [
                    'assessment' => null, 'summary' => null,
                    'workbookAssessment' => ['records' => $records, 'preview' => $preview,
                        'year' => config('workbook.assessment.year'), 'required' => $level === 2 ? 35 : count(config('workbook.assessment.numbers')),
                        'measuredCount' => $measuredCount,
                        'indicatorStatuses' => config('workbook.indicator_achievement_statuses.1.'.config('workbook.assessment.year'), []) + config('workbook.indicator_achievement_statuses.'.$level.'.'.config('workbook.assessment.year'), []),
                        'review' => $preview ? app(\App\Services\Workbook\RatingReview::class)->forRecords($records) : null],
                ];
                continue;
            }
            $assessment = config('ratings.assessments.'.$level);
            $panels[$level] = compact('level', 'rating', 'assessment', 'requirements') + ['summary' => $this->summarize($assessment)];
        }

        return compact('levels', 'selectedLevel', 'panels', 'ratingsRoute', 'preview', 'workbookMode');
    }

    public function show(int $level): RedirectResponse
    {
        abort_unless(isset(config('ratings.levels')[$level]), 404);

        return redirect()->route('ratings.index', ['level' => $level]);
    }

    private function summarize(?array $assessment): ?array
    {
        $summary = null;

        if ($assessment) {
            $criteria = collect($assessment['criteria']);
            $indicators = collect($assessment['indicators']);
            $evidence = $criteria->flatMap(fn ($criterion) => $criterion['evidence']);
            $summary = [
                'progress' => (int) round($criteria->sum(fn ($criterion) => $criterion['weight'] * $criterion['progress']) / max(1, $criteria->sum('weight'))),
                'criteria_total' => $criteria->count(),
                'criteria_completed' => $criteria->where('progress', 100)->count(),
                'evidence_total' => $evidence->count(),
                'evidence_submitted' => $evidence->where('submitted', true)->count(),
                'indicators_total' => $indicators->count(),
                'indicators_achieved' => $indicators->where('status', 'Achieved')->count(),
                'indicators_in_progress' => $indicators->where('status', 'In Progress')->count(),
                'indicators_pending' => $indicators->where('status', 'Pending')->count(),
            ];
        }

        return $summary;
    }
}
