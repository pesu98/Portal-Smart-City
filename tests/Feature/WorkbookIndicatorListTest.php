<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Workbook\IndicatorList;
use App\Services\Workbook\WorkbookPayload;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WorkbookIndicatorListTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.connections.workbook_staging.database' => ':memory:', 'workbook.sources.indicators' => 'dummy']);
        DB::purge('workbook_staging');
        $this->artisan('migrate', ['--database' => 'workbook_staging', '--path' => 'database/migrations/workbook_staging', '--force' => true])->assertSuccessful();
        DB::connection('workbook_staging')->table('rating_levels')->insert([
            ['id' => 5, 'number' => 1, 'name_en' => 'Level 1'],
            ['id' => 6, 'number' => 2, 'name_en' => 'Level 2'],
        ]);
    }

    protected function tearDown(): void
    {
        DB::disconnect('workbook_staging');
        parent::tearDown();
    }

    private function record(array $overrides = []): int
    {
        return DB::connection('workbook_staging')->table('indicators')->insertGetId(array_replace([
            'rating_level_id' => 5, 'evaluation_year' => 2025, 'number' => 1,
            'name_en' => 'Workbook test indicator', 'primary_domain' => 'governance', 'iso_category' => 'GVN',
            'meaning_ms' => 'Penerangan asal ujian', 'numerator' => '16', 'denominator' => '19',
            'calculation_type' => 'ratio', 'calculated_percent' => '84.21', 'reported_percent' => '84.21',
            'verification_status' => 'under_verification', 'internal_notes_ms' => 'SECRET INTERNAL NOTE',
            'source_check_ms' => 'SECRET CHECK', 'provenance' => '{}',
        ], $overrides));
    }

    private function admin(): void
    {
        $user = new User(['name' => 'Preview administrator', 'email' => 'preview@example.test']);
        $user->id = 1;
        $this->actingAs($user)->withSession(['admin.last_activity' => now()->timestamp]);
    }

    public function test_dummy_is_preserved_and_public_workbook_mode_hides_unpublished_records(): void
    {
        $this->record();
        $this->get('/smart-governance')->assertOk()->assertSee('Online Municipal Services')->assertDontSee('Workbook test indicator');
        config(['workbook.sources.indicators' => 'workbook']);
        $this->get('/smart-governance')->assertOk()->assertSee('No published indicators available')
            ->assertDontSee('Workbook test indicator')->assertDontSee('Online Municipal Services');
    }

    public function test_preview_requires_login_and_existing_session_policy(): void
    {
        $this->get('/admin/workbook/indicators/governance')->assertRedirect(route('login'));
        $this->admin();
        $this->withSession(['admin.last_activity' => now()->subDays(1)->timestamp])
            ->get('/admin/workbook/indicators/governance')->assertRedirect(route('login', ['expired' => 1]));
    }

    public function test_preview_shows_original_text_measurements_and_no_internal_notes(): void
    {
        $this->record();
        $this->admin();
        foreach (['en', 'bm'] as $language) {
            $response = $this->get('/admin/workbook/indicators/governance?lang='.$language);
            $response->assertOk()->assertSee('Private workbook preview')->assertSee('Workbook test indicator')
                ->assertSee('Penerangan asal ujian')->assertSee('84.21%')->assertSee('Under verification')
                ->assertSee('Unpublished record')->assertDontSee('SECRET INTERNAL NOTE')->assertDontSee('SECRET CHECK')
                ->assertDontSee('Sample 100%')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
            $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        }
        $this->get('/admin/workbook/indicators/people')->assertOk()->assertSee('No main indicators in this domain');
        $this->get('/admin/workbook/indicators/invalid')->assertNotFound();
    }

    public function test_list_scope_is_level_one_2025_numbers_one_to_ten_primary_domain_only(): void
    {
        $this->record();
        $this->record(['number' => 11]);
        $this->record(['number' => 2, 'in_current_source' => false]);
        $this->record(['evaluation_year' => 2024]);
        $this->record(['rating_level_id' => 6]);
        $this->record(['number' => 3, 'primary_domain' => 'economy']);
        $list = app(IndicatorList::class)->forDomain('governance', true);
        $this->assertSame([1], $list['records']->pluck('number')->all());
        $this->assertSame(['GVN'], $list['categories']->all());
    }

    public function test_public_gate_excludes_open_high_issues_even_if_publication_flag_is_set(): void
    {
        $id = $this->record(['number' => 9, 'is_published' => true]);
        $db = DB::connection('workbook_staging');
        $issue = $db->table('data_issues')->insertGetId([
            'rating_level_id' => 5, 'evaluation_year' => 2025, 'source_key' => 'high-test',
            'priority' => 'high', 'title_ms' => 'PRIVATE ISSUE', 'details_ms' => 'PRIVATE DETAILS',
            'suggestion_ms' => 'PRIVATE SUGGESTION',
            'status' => 'open', 'provenance' => '{}',
        ]);
        $db->table('data_issue_indicator')->insert(['data_issue_id' => $issue, 'indicator_id' => $id]);
        config(['workbook.sources.indicators' => 'workbook']);
        $this->get('/smart-governance')->assertOk()->assertDontSee('Workbook test indicator')->assertDontSee('PRIVATE ISSUE');
        $this->record(['is_published' => true, 'name_en' => 'Approved test record']);
        $this->get('/smart-governance')->assertOk()->assertSee('Approved test record')->assertDontSee('Workbook test indicator');
    }

    public function test_all_seven_domain_templates_render_workbook_lists(): void
    {
        $this->admin();
        foreach (WorkbookPayload::DOMAINS as $domain) {
            $this->get('/admin/workbook/indicators/'.$domain)->assertOk()->assertSee('data-workbook-list', false)->assertDontSee('Sample 100%');
        }
    }
}
