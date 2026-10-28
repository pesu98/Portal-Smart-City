<?php

namespace Tests\Feature;

use Tests\TestCase;

class RatingsTest extends TestCase
{
    public function test_level_one_uses_calculated_sample_totals_and_confirmed_achieved_status(): void
    {
        $this->get('/ratings')->assertRedirect(route('ratings.show', ['level' => 1]));
        $response = $this->get('/ratings/level-1')->assertOk();
        $response->assertViewHas('rating', fn ($rating) => $rating['status'] === 'Achieved');
        $response->assertViewHas('summary', fn ($summary) => $summary === [
            'progress' => 88, 'criteria_total' => 4, 'criteria_completed' => 3,
            'evidence_total' => 11, 'evidence_submitted' => 10,
            'indicators_total' => 12, 'indicators_achieved' => 9,
            'indicators_in_progress' => 2, 'indicators_pending' => 1,
        ]);
        $response->assertSee('Sample data')->assertSee('id="ratings-menu"', false)
            ->assertSee('id="primary-navigation"', false)->assertSee('id="contact"', false)
            ->assertSee('criterion-K4')->assertSee('Indicator name to be confirmed');
    }

    public function test_future_levels_share_the_template_without_inventing_assessment_results(): void
    {
        foreach ([2, 3, 4] as $level) {
            $this->get('/ratings/level-'.$level)->assertOk()->assertViewIs('pages.ratings.show')
                ->assertViewHas('summary', null)->assertSee('Assessment details forthcoming')
                ->assertDontSee('criterion-K1');
        }
        foreach (['0', '5', 'abc', '01'] as $level) {
            $this->get('/ratings/level-'.$level)->assertNotFound();
        }
    }

    public function test_progress_is_recalculated_from_the_assessment_data(): void
    {
        config(['ratings.assessments.1.criteria.3.progress' => 100]);
        $this->get('/ratings/level-1')->assertOk()->assertViewHas('summary', fn ($summary) => $summary['progress'] === 100 && $summary['criteria_completed'] === 4);
    }
}
