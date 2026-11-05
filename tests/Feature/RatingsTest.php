<?php

namespace Tests\Feature;

use Tests\TestCase;

class RatingsTest extends TestCase
{
    public function test_level_one_uses_calculated_sample_totals_and_confirmed_achieved_status(): void
    {
        $response = $this->get('/ratings')->assertOk();
        $response->assertViewHas('panels', fn ($panels) => $panels[1]['rating']['status'] === 'Achieved');
        $response->assertViewHas('panels', fn ($panels) => $panels[1]['summary'] === [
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
            $this->get('/ratings?level='.$level)->assertOk()->assertViewIs('pages.ratings.show')
                ->assertViewHas('selectedLevel', $level)
                ->assertViewHas('panels', fn ($panels) => $panels[$level]['summary'] === null && $panels[$level]['assessment'] === null)
                ->assertSee('Assessment details forthcoming')
                ->assertDontSee('id="level-'.$level.'-criterion-K1"', false);
        }
        foreach (['0', '5', 'abc', '01'] as $level) {
            $this->get('/ratings/level-'.$level)->assertNotFound();
            $this->get('/ratings?level='.$level)->assertNotFound();
        }
    }

    public function test_progress_is_recalculated_from_the_assessment_data(): void
    {
        config(['ratings.assessments.1.criteria.3.progress' => 100]);
        $this->get('/ratings')->assertOk()->assertViewHas('panels', fn ($panels) => $panels[1]['summary']['progress'] === 100 && $panels[1]['summary']['criteria_completed'] === 4);
    }

    public function test_old_urls_redirect_to_matching_level_and_menu_is_simplified(): void
    {
        foreach ([1, 2, 3, 4] as $level) {
            $this->get('/ratings/level-'.$level)->assertStatus(302)
                ->assertRedirect(route('ratings.index', ['level' => $level]));
        }
        $this->get('/ratings')->assertOk()->assertViewHas('selectedLevel', 1)
            ->assertSee('Ratings Overview')->assertSee('Domains / Indicators')
            ->assertSee('Target 2026')->assertSee('One journey.')
            ->assertDontSee('href="'.route('ratings.show', ['level' => 1]).'"', false);
        $this->get('/ratings?level[]=2')->assertNotFound();
        $this->get('/ratings?level=')->assertNotFound();
    }
}
