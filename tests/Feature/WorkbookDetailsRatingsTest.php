<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WorkbookDetailsRatingsTest extends TestCase
{
    public function test_master_catalog_preserves_all_source_entries_and_has_no_assessment_values(): void
    {
        $indicators = config('workbook_indicators.records');
        $initiatives = collect(config('workbook_initiatives.records'));
        $this->assertCount(10, $indicators);
        $this->assertCount(51, $initiatives);
        $this->assertCount(46, $initiatives->where('source_unique', true));
        $this->assertCount(6, collect($indicators)->pluck('primary_domain')->unique());
        $this->assertSame(0, collect($indicators)->where('primary_domain', 'people')->count());
        foreach ($indicators as $number => $record) {
            $this->assertSame($number, $record['number']);
            foreach (['numerator', 'denominator', 'calculated_percent', 'reported_percent', 'source_check_ms', 'verification_status', 'numerator_unit_ms', 'denominator_unit_ms'] as $field) {
                $this->assertArrayNotHasKey($field, $record);
            }
        }
        foreach ($initiatives as $id => $record) {
            $this->assertSame($id, $record['source_id']);
            $this->assertSame($indicators[$record['indicator_number']]['name_en'], $record['indicator_name_en']);
        }
        $this->assertNull($initiatives['1.1']['canonical_source_id']);
        $this->assertSame('8.1', $initiatives['1.9']['canonical_source_id']);
        $this->assertSame('mobility', $initiatives['1.9']['domain']);
        $this->assertSame('governance', $indicators[1]['primary_domain']);
    }

    public function test_hybrid_projection_uses_static_config_but_reads_live_values_and_keeps_db_unchanged(): void
    {
        $db = DB::connection('workbook_staging');
        $hash = config('workbook_indicators.metadata.source_sha256');
        $db->table('indicators')->where('id', 1)->update(['provenance' => json_encode(['source_sha256' => $hash])]);
        $before = (array) $db->table('indicators')->where('id', 1)->first();
        $catalog = app(\App\Services\Workbook\MasterCatalog::class);
        $row = \App\Models\Workbook\Indicator::findOrFail(1);
        $projected = $catalog->indicator($row);
        $this->assertSame('City Services Requested Online', $projected->name_en);
        $this->assertSame($row->numerator, $projected->numerator);
        $this->assertSame($row->source_check_ms, $projected->source_check_ms);
        $this->assertSame($before, (array) $db->table('indicators')->where('id', 1)->first());
        $db->table('indicators')->where('id', 1)->update(['calculated_percent' => '12.34', 'reported_percent' => '12.345']);
        $next = app(\App\Services\Workbook\IndicatorList::class)->records(true)->firstWhere('number', 1);
        $this->assertSame('12.34', $next->calculated_percent);
        $this->assertSame('12.345', $next->reported_percent);
        $row->evaluation_year = 2024;
        $this->assertSame($before['name_en'], $catalog->indicator($row)->name_en);
        $row->evaluation_year = 2025;
        $row->rating_level_id = 999;
        $this->assertSame($before['name_en'], $catalog->indicator($row)->name_en);
        $db->table('indicators')->where('id', 1)->update(['provenance' => '{"source_sha256":"new-revision"}']);
        $this->assertSame($before['name_en'], $catalog->indicator($row->fresh())->name_en);
    }

    public function test_initiatives_group_only_explicit_canonical_links_and_respect_publication_and_domain(): void
    {
        config(['initiative_catalog.source' => 'workbook', 'workbook.sources.initiatives' => 'workbook']);
        $db = DB::connection('workbook_staging');
        $db->table('indicators')->whereIn('id', [1, 2, 9])->update(['is_published' => true]);
        $db->table('initiatives')->update(['is_published' => true, 'domain' => 'mobility']);
        $db->table('indicator_initiative')->update(['is_published' => true]);
        $link = (array) $db->table('indicator_initiative')->first();
        unset($link['id']);
        $db->table('indicator_initiative')->insert(array_replace($link, ['indicator_id' => 2, 'source_id' => '2.99', 'mapping_status' => 'explicit_alias']));
        $db->table('indicator_initiative')->insert(array_replace($link, ['indicator_id' => 9, 'source_id' => '9.99']));
        $service = app(\App\Services\Workbook\InitiativeList::class);
        $records = $service->records();
        $this->assertCount(1, $records);
        $this->assertSame('mobility', $records[0]['domain']);
        $this->assertSame([1, 2], $records[0]['indicator_numbers']);
        $this->assertSame(['1.1', '2.99'], $records[0]['association_ids']);
        $this->get('/initiatives')->assertOk()->assertSee('Sistem ujian')->assertSee('data-domain="mobility"', false)->assertDontSee('PRIVATE');
        $db->table('initiatives')->update(['is_published' => false]);
        $this->assertCount(0, $service->records());
        $this->get('/initiatives')->assertOk()->assertDontSee('Sistem ujian');
        config(['initiative_catalog.source' => 'dummy', 'workbook.sources.initiatives' => 'dummy']);
        $this->get('/initiatives')->assertOk()->assertSee('Iskandar Robotics and Drone Zone');
    }

    public function test_review_notes_are_available_only_in_authenticated_ratings_review(): void
    {
        config(['workbook.sources.ratings' => 'workbook']);
        DB::connection('workbook_staging')->table('indicators')->update(['is_published' => true]);
        $this->get('/ratings')->assertOk()->assertDontSee('PRIVATE')->assertDontSee('data-rating-review=', false);
        $this->get('/admin/workbook/ratings')->assertRedirect();
        $this->admin();
        $this->get('/admin/workbook/ratings')->assertOk()->assertSee('PRIVATE SEMAKAN')->assertSee('PRIVATE ISSUE DETAIL')
            ->assertSee('PRIVATE CATATAN')->assertSee('Held for review')->assertSee('data-rating-review="9"', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_delivered_by_colours_follow_the_canonical_system_across_indicators(): void
    {
        $db = DB::connection('workbook_staging');
        $original = (array) $db->table('indicator_initiative')->first();
        unset($original['id']);
        $db->table('indicator_initiative')->insert(array_replace($original, [
            'indicator_id' => 2, 'source_id' => '2.99', 'mapping_status' => 'explicit_alias',
        ]));
        $service = app(\App\Services\Workbook\IndicatorDetail::class);
        $theme = $service->forNumber(1, true)['initiatives']->first()['colour_theme'];
        $this->assertContains($theme, ['teal', 'blue', 'green', 'amber', 'violet', 'rose']);
        $this->assertSame($theme, $service->forNumber(2, true)['initiatives']->first()['colour_theme']);
        // Removing an earlier list entry must not change the remaining system's colour.
        $db->table('indicator_initiative')->where('indicator_id', 1)->delete();
        $this->assertSame($theme, $service->forNumber(2, true)['initiatives']->first()['colour_theme']);
        $this->admin();
        $this->get('/admin/workbook/indicator/2')->assertOk()->assertSee('data-system-theme="'.$theme.'"', false);
    }

    public function test_delivered_by_uses_confirmed_canonical_status_instead_of_calculation_role(): void
    {
        $this->admin();
        $url = '/admin/workbook/indicator/1';
        $this->get($url)->assertOk()->assertSee('Delivered by')->assertSee('Status not confirmed')
            ->assertDontSee('wb-role', false)->assertDontSee('wb-system-facts', false)
            ->assertDontSee('Agensi ujian')->assertDontSee('Platform bernama');
        foreach (['active' => 'Active', 'inactive' => 'Inactive', 'invalid' => 'Status not confirmed'] as $status => $label) {
            config(['workbook.initiative_operating_statuses' => [1 => [2025 => ['1.1' => $status]]]]);
            $this->get($url)->assertOk()->assertSee($label);
        }
        // An alias uses its canonical system status; another year's status is ignored.
        DB::connection('workbook_staging')->table('indicator_initiative')->update(['source_id' => '1.99']);
        config(['workbook.initiative_operating_statuses' => [1 => [2025 => ['1.1' => 'inactive', '1.99' => 'active']]]]);
        $data = app(\App\Services\Workbook\IndicatorDetail::class)->forNumber(1, true);
        $this->assertSame('inactive', $data['initiatives']->first()['operating_status']);
        config(['workbook.initiative_operating_statuses' => [1 => [2024 => ['1.1' => 'active']]]]);
        $this->get($url)->assertOk()->assertSee('Status not confirmed');
        $this->assertSame('Numerator', DB::connection('workbook_staging')->table('indicator_initiative')->value('role'));
    }

    public function test_restructured_details_only_link_eligible_related_indicators_and_do_not_invent_targets(): void
    {
        config(['workbook.sources.indicator_details' => 'workbook']);
        $db = DB::connection('workbook_staging');
        $db->table('indicators')->whereIn('number', [1, 2, 9])->update(['is_published' => true]);
        $data = app(\App\Services\Workbook\IndicatorDetail::class)->forNumber(1);
        $this->assertSame([2], $data['related']->pluck('number')->all());
        $this->assertSame(['economy'], $data['secondaryDomains']->all());
        $this->get('/indicators/1')->assertOk()->assertSee('wb-hero-summary', false)
            ->assertSee('Measurement overview')->assertSee('Standards reference')->assertSee('Related indicators')
            ->assertSee('Not supplied')->assertSee(route('indicators.show', ['number' => 2, 'lang' => 'en']), false)
            ->assertDontSee(route('indicators.show', ['number' => 9, 'lang' => 'en']), false)
            ->assertDontSee('Overall achievement')->assertDontSee('Beroperasi');
    }

    public function test_publication_preserves_holds_and_dry_run_changes_nothing(): void
    {
        config(['workbook.withheld_association_exceptions' => []]);
        $db = DB::connection('workbook_staging');
        $db->table('indicator_initiative')->where('indicator_id', 1)->update(['mapping_status' => 'unresolved', 'initiative_id' => null]);
        $publisher = app(\App\Services\Workbook\PublishAssessment::class);
        $preview = $publisher->run(true);
        $this->assertSame([2, 3, 4, 5, 6, 7, 8, 10], $preview['eligible']);
        $this->assertSame([1, 9], array_column($preview['blocked'], 'number'));
        $this->assertSame(0, $db->table('indicators')->where('is_published', true)->count());
        $publisher->run();
        $this->assertSame(8, $db->table('indicators')->where('is_published', true)->count());
        $this->assertSame(0, $db->table('indicator_initiative')->where('is_published', true)->count());
        $this->assertSame(0, $db->table('supporting_data')->where('is_published', true)->count());
        $this->assertSame('open', $db->table('data_issues')->where('id', 1)->value('status'));
    }

    public function test_owner_approved_measurement_publishes_without_unresolved_osc_link(): void
    {
        $db = DB::connection('workbook_staging');
        $db->table('indicator_initiative')->where('indicator_id', 1)->update(['mapping_status' => 'unresolved', 'initiative_id' => null]);
        $result = app(\App\Services\Workbook\PublishAssessment::class)->run();
        $this->assertSame([1, 2, 3, 4, 5, 6, 7, 8, 10], $result['eligible']);
        $this->assertSame([9], array_column($result['blocked'], 'number'));
        $this->assertSame(0, $db->table('indicator_initiative')->where('is_published', true)->count());
        config(['workbook.sources.indicator_details' => 'workbook']);
        $this->get('/indicators/1')->assertOk()->assertSee('84.21%')->assertDontSee('Sistem ujian');
        $this->get('/indicators/9')->assertNotFound();
        // Approval is for source ID 1.1 only; it cannot waive other unresolved links.
        $db->table('indicator_initiative')->where('indicator_id', 1)->update(['source_id' => '1.99']);
        $this->get('/indicators/1')->assertNotFound();
    }

    public function test_publication_includes_eligible_children_and_is_idempotent(): void
    {
        $publisher = app(\App\Services\Workbook\PublishAssessment::class);
        $result = $publisher->run();
        $this->assertSame(9, $result['counts']['indicators']);
        $db = DB::connection('workbook_staging');
        foreach (['initiatives', 'indicator_initiative', 'supporting_data'] as $table) {
            $this->assertSame(1, $db->table($table)->where('is_published', true)->count());
        }
        $this->assertSame($result['counts'], $publisher->run()['counts']);
        config(['workbook.sources.ratings' => 'workbook', 'workbook.sources.indicator_details' => 'workbook']);
        $this->get('/indicators/1')->assertOk()->assertSee('Sistem ujian')->assertDontSee('Jadual asal ujian')->assertDontSee('PRIVATE');
        $this->get('/indicators/9')->assertNotFound();
        $this->get('/ratings')->assertOk()->assertSee('Test indicator 1')->assertDontSee('Test indicator 9');
    }

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.connections.workbook_staging.database' => ':memory:',
            'workbook.sources.indicator_details' => 'dummy', 'workbook.sources.ratings' => 'dummy']);
        DB::purge('workbook_staging');
        $this->artisan('migrate', ['--database' => 'workbook_staging', '--path' => 'database/migrations/workbook_staging', '--force' => true])->assertSuccessful();
        $db = DB::connection('workbook_staging');
        $db->table('rating_levels')->insert(['id' => 8, 'number' => 1, 'name_en' => 'Level 1']);
        foreach (range(1, 10) as $number) {
            $db->table('indicators')->insert([
                'id' => $number, 'rating_level_id' => 8, 'evaluation_year' => 2025, 'number' => $number,
                'name_en' => 'Test indicator '.$number, 'primary_domain' => 'governance', 'iso_category' => 'GVN',
                'meaning_ms' => 'Maksud asal ujian', 'source_department_ms' => 'Jabatan ujian', 'iso_reference_ms' => 'Rujukan ISO ujian',
                'numerator' => $number === 10 ? '1' : '16', 'numerator_unit_ms' => $number === 10 ? 'liputan (%)' : 'unit',
                'denominator' => $number === 10 ? '666893' : '19', 'denominator_unit_ms' => $number === 10 ? 'penduduk' : 'unit',
                'calculation_type' => $number === 10 ? 'direct_percentage' : 'ratio',
                'calculated_percent' => $number === 10 ? '100.00' : '84.21', 'reported_percent' => $number === 10 ? '100' : '84.21',
                'verification_status' => 'under_verification', 'internal_notes_ms' => 'PRIVATE CATATAN', 'source_check_ms' => 'PRIVATE SEMAKAN', 'provenance' => '{}',
            ]);
        }
        $db->table('indicator_domains')->insert(['indicator_id' => 1, 'domain' => 'economy']);
        $db->table('initiatives')->insert([
            'id' => 1, 'rating_level_id' => 8, 'evaluation_year' => 2025, 'source_id' => '1.1', 'domain' => 'governance',
            'name_ms' => 'Sistem ujian', 'candidate_url' => 'https://example.test/platform', 'provenance' => '{}',
        ]);
        $db->table('indicator_initiative')->insert([
            'indicator_id' => 1, 'initiative_id' => 1, 'source_id' => '1.1', 'domain' => 'governance',
            'role' => 'Numerator', 'source_unique' => true, 'mapping_status' => 'resolved',
            'source_record' => json_encode(['name_ms' => 'Sistem ujian', 'description_ms' => '<script>bad()</script>',
                'platform_ms' => 'Platform bernama', 'agency_ms' => 'Agensi ujian', 'cross_reference_ms' => 'PRIVATE CROSS REFERENCE']),
        ]);
        $db->table('supporting_data')->insert([
            'id' => 1, 'rating_level_id' => 8, 'evaluation_year' => 2025, 'source_key' => 'test-table', 'title_ms' => 'Jadual asal ujian',
            'cells' => json_encode([
                [['cell' => 'A4', 'value' => 'Saluran'], ['cell' => 'B4', 'value' => 'Bilangan'], ['cell' => 'C4', 'value' => 'Kadar']],
                [['cell' => 'A5', 'value' => 'Sistem'], ['cell' => 'C5', 'value' => 0, 'formula' => '=PRIVATE_FORMULA']],
            ]), 'internal_notes' => json_encode([['value' => 'PRIVATE SUPPORT NOTE']]),
        ]);
        $db->table('supporting_data_indicator')->insert(['supporting_data_id' => 1, 'indicator_id' => 1]);
        $db->table('data_issues')->insert([
            'id' => 1, 'rating_level_id' => 8, 'evaluation_year' => 2025, 'source_key' => 'high', 'priority' => 'high',
            'title_ms' => 'PRIVATE ISSUE', 'details_ms' => 'PRIVATE ISSUE DETAIL', 'suggestion_ms' => 'PRIVATE ADVICE', 'provenance' => '{}',
        ]);
        $db->table('data_issue_indicator')->insert(['data_issue_id' => 1, 'indicator_id' => 9]);
    }

    protected function tearDown(): void
    {
        DB::disconnect('workbook_staging');
        parent::tearDown();
    }

    private function admin(): void
    {
        $user = new User(['name' => 'Test admin']);
        $user->id = 1;
        $this->actingAs($user)->withSession(['admin.last_activity' => now()->timestamp]);
    }

    public function test_dummy_and_publication_flags_are_independent(): void
    {
        $this->get('/intelligent-traffic-light')->assertOk()->assertSee('Sample');
        $this->get('/indicators/1')->assertNotFound();
        $this->get('/ratings')->assertOk()->assertSee('88%')->assertSee('12 required indicators');
        config(['workbook.sources.indicator_details' => 'workbook']);
        $this->get('/intelligent-traffic-light')->assertRedirect(route('indicators.show', ['number' => 9]));
        $this->get('/indicators/9')->assertNotFound();
        $this->get('/ratings')->assertOk()->assertSee('88%');
        config(['workbook.sources.ratings' => 'workbook']);
        $this->get('/ratings')->assertOk()->assertSee('10 required indicators')->assertSee('No published measurements available')
            ->assertDontSee('Test indicator 1')->assertDontSee('88%')->assertDontSee('12 required indicators');
    }

    public function test_private_detail_and_ratings_require_active_login(): void
    {
        foreach (['/admin/workbook/indicator/1', '/admin/workbook/ratings'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        $this->admin();
        $this->withSession(['admin.last_activity' => now()->subDays(1)->timestamp])
            ->get('/admin/workbook/ratings')->assertRedirect(route('login', ['expired' => 1]));
    }

    public function test_detail_contains_source_fields_and_tables_but_not_internal_data_or_unsafe_markup(): void
    {
        $this->admin();
        $response = $this->get('/admin/workbook/indicator/1?lang=bm');
        $response->assertOk()->assertSee('Maksud asal ujian')->assertSee('Jabatan ujian')->assertSee('Rujukan ISO ujian')
            ->assertSee('Smart Economy')->assertSee('Sistem ujian')->assertSee('Numerator')->assertDontSee('Jadual asal ujian')
            ->assertSee('Under verification')->assertDontSee('PRIVATE')->assertDontSee('<script>bad()', false)
            ->assertSee('&lt;script&gt;bad()', false)->assertDontSee('href="https://example.test/platform"', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $data = app(\App\Services\Workbook\IndicatorDetail::class)->forNumber(1, true);
        $this->assertSame(['Sistem', null, 0], $data['supporting'][0]['rows'][1]);
        foreach ([0, 11, 99] as $number) {
            $this->get('/admin/workbook/indicator/'.$number)->assertNotFound();
        }
    }

    public function test_direct_percentage_uses_coverage_and_population_context(): void
    {
        $this->admin();
        $this->get('/admin/workbook/indicator/10')->assertOk()->assertSee('100.00%')->assertSee('Population context (not a divisor)')
            ->assertSee('666893')->assertDontSee('(Numerator ÷ denominator)');
    }

    public function test_public_children_need_their_own_publication_and_urls_need_verification(): void
    {
        config(['workbook.sources.indicator_details' => 'workbook']);
        $db = DB::connection('workbook_staging');
        $db->table('indicators')->where('id', 1)->update(['is_published' => true]);
        $this->get('/indicators/1')->assertOk()->assertDontSee('Sistem ujian')->assertDontSee('Jadual asal ujian');
        foreach (['initiatives', 'indicator_initiative', 'supporting_data'] as $table) {
            $db->table($table)->update(['is_published' => true]);
        }
        $this->get('/indicators/1')->assertOk()->assertSee('Sistem ujian')->assertDontSee('Jadual asal ujian')->assertDontSee('PRIVATE')
            ->assertDontSee('href="https://example.test/platform"', false);
        $db->table('initiatives')->update(['url_verified' => true]);
        $this->get('/indicators/1')->assertOk()->assertSee('href="https://example.test/platform"', false);
        $db->table('initiatives')->update(['candidate_url' => 'javascript:alert(1)']);
        $this->get('/indicators/1')->assertOk()->assertDontSee('javascript:alert(1)');
        $db->table('indicators')->where('id', 9)->update(['is_published' => true]);
        $this->get('/indicators/9')->assertNotFound();
    }

    public function test_ratings_preview_uses_exactly_ten_records_with_no_invented_scores(): void
    {
        $this->admin();
        $response = $this->get('/admin/workbook/ratings');
        $response->assertOk()->assertSee('10 required indicators')->assertSee('not confirmed MBIP assessment rules or results')->assertDontSee('88%')
            ->assertDontSee('12 required indicators')->assertDontSee('Indicators achieved')->assertSee('PRIVATE ISSUE')
            ->assertSee(route('admin.workbook.indicator', ['number' => 1, 'lang' => 'en']), false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertSame(10, substr_count($response->getContent(), 'data-workbook-indicator='));
        foreach ([1, 2, 3, 4] as $level) {
            $this->get('/admin/workbook/ratings?level='.$level)->assertOk()->assertSee('data-selected-level="'.$level.'"', false)
                ->assertSee(route('admin.workbook.ratings', ['level' => $level]), false);
        }
        foreach (['0', '5', 'abc', '1.0', ''] as $level) {
            $this->get('/admin/workbook/ratings?level='.$level)->assertNotFound();
        }
        $this->get('/admin/workbook/ratings?level[]=1')->assertNotFound();
        $this->assertSame(0, DB::connection('workbook_staging')->table('indicators')->where('is_published', true)->count());
    }

    public function test_public_ratings_excludes_high_issues_and_unpublished_records(): void
    {
        config(['workbook.sources.ratings' => 'workbook', 'workbook.sources.indicator_details' => 'workbook']);
        DB::connection('workbook_staging')->table('indicators')->whereIn('id', [1, 9])->update(['is_published' => true]);
        $response = $this->get('/ratings');
        $response->assertOk()->assertSee('Test indicator 1')->assertDontSee('Test indicator 9')->assertDontSee('Test indicator 2')
            ->assertDontSee('88%')->assertSee('10 required indicators')->assertSee(route('indicators.show', ['number' => 1, 'lang' => 'en']), false);
        $this->assertSame(1, substr_count($response->getContent(), 'data-workbook-indicator='));
    }

    public function test_ratings_keeps_indicator_cards_without_the_measurement_table(): void
    {
        config(['workbook.sources.ratings' => 'workbook']);
        $db = DB::connection('workbook_staging');
        $db->table('indicators')->where('id', 3)->update([
            'is_published' => true, 'calculated_percent' => '58.66', 'reported_percent' => '58.77',
        ]);
        $db->table('indicators')->where('id', 9)->update(['is_published' => true]);
        $response = $this->get('/ratings')->assertOk()
            ->assertSee('Measurements available')->assertDontSee('View indicator measurements')
            ->assertDontSee('rating-measurements-disclosure')->assertDontSee('58.66%')->assertDontSee('58.77%')
            ->assertSee('data-workbook-indicator="3"', false)
            ->assertDontSee('data-workbook-indicator="9"', false)->assertDontSee('88%')
            ->assertSee('assessment decision are not supplied');
        $data = $response->viewData('panels')[1]['workbookAssessment'];
        $this->assertSame(1, $data['measuredCount']);
        $this->assertSame(10, $data['required']);
    }

    public function test_owner_confirmed_achievement_is_separate_from_measurements_and_publication(): void
    {
        config(['workbook.sources.ratings' => 'workbook']);
        DB::connection('workbook_staging')->table('indicators')->whereIn('id', [3, 9])->update(['is_published' => true]);
        $response = $this->get('/ratings')->assertOk()
            ->assertSee('data-workbook-indicator="3"', false)
            ->assertDontSee('data-workbook-indicator="9"', false)
            ->assertSee('data-indicator-status="achieved"', false);
        $this->assertSame('achieved', $response->viewData('panels')[1]['workbookAssessment']['indicatorStatuses'][3]);
        $this->assertSame(2, substr_count($response->getContent(), 'data-indicator-status="achieved"'));

        config(['workbook.indicator_achievement_statuses' => []]);
        $response = $this->get('/ratings')->assertOk()->assertSee('data-indicator-status="unconfirmed"', false);
        // Only the legend has an achieved icon when no owner confirmation is configured.
        $this->assertSame(1, substr_count($response->getContent(), 'data-indicator-status="achieved"'));
        $this->assertSame([], $response->viewData('panels')[1]['workbookAssessment']['indicatorStatuses']);
    }
}
