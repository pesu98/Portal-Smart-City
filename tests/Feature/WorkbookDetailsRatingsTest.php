<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WorkbookDetailsRatingsTest extends TestCase
{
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
            ->assertSee('Smart Economy')->assertSee('Sistem ujian')->assertSee('Numerator')->assertSee('Jadual asal ujian')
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
        $this->get('/indicators/1')->assertOk()->assertSee('Sistem ujian')->assertSee('Jadual asal ujian')->assertDontSee('PRIVATE')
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
        $response->assertOk()->assertSee('10 required indicators')->assertSee('Data pending')->assertDontSee('88%')
            ->assertDontSee('12 required indicators')->assertDontSee('Indicators achieved')->assertDontSee('PRIVATE ISSUE')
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
}
