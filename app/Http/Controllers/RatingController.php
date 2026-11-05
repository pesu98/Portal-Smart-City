<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class RatingController extends Controller
{
    public function index(Request $request): View
    {
        $levels = config('ratings.levels');
        $query = $request->query();
        $selected = array_key_exists('level', $query) ? $query['level'] : '1';
        abort_unless(is_string($selected) && in_array($selected, ['1', '2', '3', '4'], true), 404);
        $selectedLevel = (int) $selected;
        $panels = [];
        foreach ($levels as $level => $rating) {
            $assessment = config('ratings.assessments.'.$level);
            $panels[$level] = compact('level', 'rating', 'assessment') + ['summary' => $this->summarize($assessment)];
        }

        return view('pages.ratings.show', compact('levels', 'selectedLevel', 'panels'));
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
