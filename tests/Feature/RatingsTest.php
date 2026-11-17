<?php

namespace Tests\Feature;

use Tests\TestCase;

class RatingsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // This suite covers the retained sample mode, independently of local .env flags.
        config(['workbook.sources.ratings' => 'dummy']);
    }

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
                ->assertSee('MBIP assessment results pending')
                ->assertSee('id="level-'.$level.'-criterion-K1"', false);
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

    public function test_all_levels_have_distinct_reference_requirements_without_creating_scores(): void
    {
        $weights = [1 => [20, 10, 20, 50], 2 => [20, 10, 20, 50], 3 => [5, 5, 20, 70], 4 => [20, 10, 20, 50]];
        $counts = [1 => 10, 2 => 35, 3 => 63, 4 => 85];
        foreach ($weights as $level => $expected) {
            $response = $this->get('/ratings?level='.$level)->assertOk();
            $response->assertViewHas('panels', function ($panels) use ($level, $expected, $counts) {
                $reference = $panels[$level]['requirements'];
                return array_column($reference['criteria'], 'weight') === $expected
                    && $reference['indicators'] === $counts[$level]
                    && array_sum($expected) === 100;
            });
            foreach (['K1', 'K2', 'K3', 'K4'] as $code) {
                $response->assertSee('id="level-'.$level.'-criterion-'.$code.'"', false);
                $response->assertSee(config('rating_requirements.levels.'.$level.'.criteria.'.$code.'.name'));
                $response->assertSee(config('rating_requirements.levels.'.$level.'.criteria.'.$code.'.english'));
            }
            $response->assertSee('https://smart.putrajaya.my/ms/rating/t'.$level.'/')
                ->assertSee('not confirmed MBIP assessment rules or results');
        }
        $this->assertStringContainsString('draft', config('rating_requirements.levels.1.criteria.K1.description'));
        $this->assertStringContainsString('approved final', config('rating_requirements.levels.2.criteria.K1.description'));
        $this->assertStringContainsString('75%', config('rating_requirements.levels.3.criteria.K1.description'));
        $this->assertCount(7, config('rating_requirements.levels.3.criteria.K3.components'));
        $this->assertStringContainsString('AI', config('rating_requirements.levels.4.criteria.K3.description'));
        foreach (['K1', 'K2', 'K3', 'K4'] as $code) {
            $names = collect(config('rating_requirements.levels'))->map(fn ($level) => $level['criteria'][$code]['name']);
            $this->assertCount(4, $names->unique());
        }
        $this->get('/ratings')->assertDontSee('Weightage needs confirmation')
            ->assertSee('overview lists 61')->assertDontSee('zero weight does not establish an exemption');
    }

    public function test_old_urls_redirect_to_matching_level_and_menu_is_simplified(): void
    {
        foreach ([1, 2, 3, 4] as $level) {
            $this->get('/ratings/level-'.$level)->assertStatus(302)
                ->assertRedirect(route('ratings.index', ['level' => $level]));
        }
        $this->get('/ratings')->assertOk()->assertViewHas('selectedLevel', 1)
            ->assertSee('Ratings Overview')->assertSee('Domains / Indicators')
            ->assertSee('Target 2026')->assertSee('Smart City Rating Programme')
            ->assertDontSee('href="'.route('ratings.show', ['level' => 1]).'"', false);
        $this->get('/ratings?level[]=2')->assertNotFound();
        $this->get('/ratings?level=')->assertNotFound();
    }
}
