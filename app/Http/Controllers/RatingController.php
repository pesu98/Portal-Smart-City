<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class RatingController extends Controller
{
    public function show(int $level): View
    {
        $levels = config('ratings.levels');
        abort_unless(isset($levels[$level]), 404);
        $rating = $levels[$level];
        $assessment = config('ratings.assessments.'.$level);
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

        return view('pages.ratings.show', compact('levels', 'level', 'rating', 'assessment', 'summary'));
    }
}
