<?php

namespace Tests\Feature;

use App\Models\Workbook\Indicator;
use App\Services\Workbook\StagingImporter;
use App\Services\Workbook\WorkbookPayload;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use LogicException;
use RuntimeException;
use Tests\TestCase;

class WorkbookImportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['workbook.withheld_association_exceptions' => []]);
        config(['workbook.sources' => ['indicators' => 'dummy', 'indicator_details' => 'dummy', 'ratings' => 'dummy']]);
        config(['database.connections.workbook_staging.database' => ':memory:']);
        DB::purge('workbook_staging');
        $this->artisan('migrate', ['--database' => 'workbook_staging', '--path' => 'database/migrations/workbook_staging', '--force' => true])->assertSuccessful();
    }

    protected function tearDown(): void
    {
        DB::disconnect('workbook_staging');
        parent::tearDown();
    }

    // Small, explicit test fixture. Never used as imported/public assessment data.
    private function payload(): array
    {
        $base = ['iso_category' => 'TRN', 'source_department_ms' => 'Jabatan ujian', 'numerator_unit_ms' => 'unit', 'denominator_unit_ms' => 'unit', 'calculation_type' => 'ratio', 'secondary_domains' => [], 'iso_reference_ms' => 'Rujukan ujian', 'meaning_ms' => 'Teks asal', 'internal_notes_ms' => 'PRIVATE NOTE', 'source_check_ms' => 'Sepadan', 'provenance' => ['sheet' => 'Indikator', 'row' => 5]];
        $indicators = [
            ['number' => 1, 'name_en' => 'City Services Requested Online', 'primary_domain' => 'governance', 'numerator' => '16', 'denominator' => '19', 'cached_fraction' => '0.842105263157895', 'reported_fraction' => '0.8421', 'initiative_count' => 3] + $base,
            ['number' => 9, 'name_en' => 'Smart Traffic Light', 'primary_domain' => 'mobility', 'numerator' => '92', 'denominator' => '179', 'cached_fraction' => '0.513966480446927', 'reported_fraction' => '0.514', 'initiative_count' => 1] + $base,
            ['number' => 10, 'name_en' => 'Fast Broadband', 'primary_domain' => 'infrastructure', 'numerator' => '1', 'denominator' => '666893', 'cached_fraction' => '1', 'reported_fraction' => '1', 'initiative_count' => 1, 'calculation_type' => 'direct_percentage', 'numerator_unit_ms' => 'liputan (%)'] + $base,
        ];
        $initiatives = [];
        foreach ([['1.1', 1, false, null], ['1.10', 1, true, '1.10'], ['1.11', 1, false, '1.10'], ['9.1', 9, true, '9.1'], ['10.1', 10, true, '10.1']] as [$id, $number, $unique, $canonical]) {
            $indicator = collect($indicators)->firstWhere('number', $number);
            $initiatives[] = ['source_id' => $id, 'indicator_number' => $number, 'indicator_name_en' => $indicator['name_en'], 'domain' => $indicator['primary_domain'], 'name_ms' => 'Sistem '.$id, 'description_ms' => 'Penerangan asal', 'agency_ms' => 'Jabatan', 'type_ms' => 'Sistem', 'scale_ms' => '-', 'platform_ms' => 'Portal bernama', 'role' => 'Numerator', 'cross_reference_ms' => $unique ? null : ($canonical ? 'Sama dengan '.$canonical : 'Sama dengan 2.1-2.4'), 'source_unique' => $unique, 'canonical_source_id' => $canonical, 'provenance' => ['sheet' => 'Inisiatif', 'row' => 5]];
        }
        $domains = [];
        foreach (WorkbookPayload::DOMAINS as $domain) {
            $domains[] = ['domain' => $domain, 'indicators' => collect($indicators)->where('primary_domain', $domain)->count(), 'associations' => collect($initiatives)->where('domain', $domain)->count(), 'unique_initiatives' => collect($initiatives)->where('domain', $domain)->where('source_unique', true)->count()];
        }

        return [
            'schema_version' => 1,
            'metadata' => ['source_file' => 'test-fixture.xlsx', 'source_namespace' => 'mbip', 'source_sha256' => str_repeat('a', 64), 'source_title' => 'TAHAP 2', 'level_confirmation' => 'Owner confirmed Level 1', 'confirmed_level' => 1, 'evaluation_year' => 2025, 'translated' => false, 'formula_count' => 1],
            'summary' => ['indicators' => 3, 'associations' => 5, 'unique_initiatives' => 3, 'domains_with_primary_indicators' => 3, 'domains' => $domains],
            'indicators' => $indicators, 'initiatives' => $initiatives,
            'data_issues' => [['source_key' => '1', 'indicator_numbers' => [9], 'priority' => 'high', 'title_ms' => 'Percanggahan', 'details_ms' => '92 vs 34', 'suggestion_ms' => 'Sahkan sumber', 'provenance' => ['sheet' => 'Semakan Data', 'row' => 4]]],
            'supporting_data' => [['source_key' => 'support-1', 'indicator_numbers' => [1, 9], 'title_ms' => 'Jadual ujian', 'cells' => [[['cell' => 'A1', 'value' => 0, 'formula' => null]]], 'internal_notes' => [[['cell' => 'A2', 'value' => 'Private issue note']]]]],
            'formula_cache' => [['sheet' => 'Indikator', 'cell' => 'K5', 'formula' => '=G5/I5', 'value' => 0.842105263157895]],
        ];
    }

    private function import(?array $payload = null): array
    {
        $data = $payload ?? $this->payload();
        (new WorkbookPayload)->validate($data, $data['metadata']['confirmed_level'], $data['metadata']['evaluation_year']);

        return (new StagingImporter)->import($data, hash('sha256', json_encode($data)));
    }

    public function test_import_is_isolated_unpublished_exact_and_idempotent(): void
    {
        $first = $this->import();
        $db = DB::connection('workbook_staging');
        $this->assertSame(3, $db->table('indicators')->count());
        $this->assertSame(5, $db->table('indicator_initiative')->count());
        $this->assertSame(3, $db->table('initiatives')->count());
        $this->assertSame(2, $db->table('supporting_data_indicator')->count());
        $this->assertNull($db->table('indicator_initiative')->where('source_id', '1.1')->value('initiative_id'));
        $this->assertNotNull($db->table('indicator_initiative')->where('source_id', '1.10')->value('initiative_id'));
        foreach (['indicators', 'initiatives', 'indicator_initiative', 'supporting_data'] as $table) {
            $this->assertSame(0, $db->table($table)->where('is_published', true)->count());
        }
        $this->assertSame('100.00', Indicator::where('number', 10)->value('calculated_percent'));
        $this->assertSame('84.21', Indicator::where('number', 1)->value('calculated_percent'));
        $this->assertSame('TAHAP 2', $db->table('import_runs')->value('source_title'));
        $this->assertEquals(1, $db->table('import_runs')->value('confirmed_level'));
        $before = (new StagingImporter)->snapshot();
        $second = $this->import();
        $this->assertTrue($second['unchanged']);
        $this->assertSame($first['id'], $second['id']);
        $this->assertSame($before, (new StagingImporter)->snapshot());
        $this->assertSame(1, $db->table('import_runs')->count());
        $this->assertSame(0, Indicator::published()->count());
        $this->assertSame('dummy', config('workbook.sources.indicators'));
        $this->assertNotSame(DB::connection()->getName(), $db->getName());
    }

    public function test_decimal_mismatch_and_missing_values_are_not_fabricated(): void
    {
        $reader = new WorkbookPayload;
        $row = ['numerator' => '28489', 'denominator' => '31229', 'calculation_type' => 'ratio', 'reported_fraction' => '0.91235'];
        $this->assertSame(['calculated_percent' => '91.23', 'reported_percent' => '91.235', 'verification_status' => 'mismatch'], $reader->percentages($row));
        $row['denominator'] = '0';
        $this->assertNull($reader->percentages($row)['calculated_percent']);
        $this->assertSame('data_pending', $reader->percentages($row)['verification_status']);
        $row['denominator'] = null;
        $this->assertNull($reader->percentages($row)['calculated_percent']);
    }

    public function test_dry_run_never_writes_database(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'workbook-test-');
        try {
            file_put_contents($file, json_encode($this->payload()));
            $this->artisan('indicators:import', ['file' => $file, '--level' => '1', '--year' => '2025', '--dry-run' => true])->assertSuccessful();
            $this->assertSame(0, DB::connection('workbook_staging')->table('import_runs')->count());
            $this->assertSame(0, Indicator::count());
            $this->artisan('indicators:import', ['file' => $file, '--level' => '2', '--year' => '2025'])->assertFailed();
            $this->assertSame(0, Indicator::count());
        } finally {
            unlink($file);
        }
    }

    public function test_missing_cache_duplicate_ids_and_false_summary_are_rejected(): void
    {
        foreach (['cache', 'duplicate', 'summary', 'stale-cache', 'alias'] as $fault) {
            $data = $this->payload();
            if ($fault === 'cache') {
                $data['formula_cache'][0]['value'] = null;
            }
            if ($fault === 'duplicate') {
                $data['initiatives'][1]['source_id'] = '1.1';
            }
            if ($fault === 'summary') {
                $data['summary']['indicators'] = 99;
            }
            if ($fault === 'stale-cache') {
                $data['indicators'][0]['cached_fraction'] = '0.1';
            }
            if ($fault === 'alias') {
                $data['initiatives'][2]['canonical_source_id'] = '9.1';
            }
            try {
                (new WorkbookPayload)->validate($data, 1, 2025);
                $this->fail('Accepted invalid '.$fault);
            } catch (ValidationException|\InvalidArgumentException $e) {
                $this->assertNotEmpty($e->getMessage());
            }
        }
    }

    public function test_high_issue_blocks_model_publication_and_public_scope(): void
    {
        $this->import();
        $indicator = Indicator::where('number', 9)->firstOrFail();
        $this->assertFalse($indicator->canPublish());
        $this->assertTrue($indicator->hasOpenHighIssue());
        try {
            $indicator->update(['is_published' => true]);
            $this->fail('High issue was published');
        } catch (LogicException $e) {
            $this->assertStringContainsString('High', $e->getMessage());
        }
        // Query-time defense even if a future bulk SQL update bypasses model events.
        DB::connection('workbook_staging')->table('indicators')->where('id', $indicator->id)->update(['is_published' => true]);
        $this->assertSame(0, Indicator::published()->count());
        $this->assertFalse(Indicator::where('number', 1)->first()->canPublish());
        $serialized = Indicator::where('number', 1)->first()->toArray();
        foreach (['internal_notes_ms', 'source_check_ms', 'provenance'] as $field) {
            $this->assertArrayNotHasKey($field, $serialized);
        }
        $this->expectException(RuntimeException::class);
        $this->import();
    }

    public function test_rollback_restores_prior_snapshot_and_refuses_review_overwrite(): void
    {
        $run = $this->import();
        (new StagingImporter)->rollback($run['id']);
        $this->assertSame(0, Indicator::count());
        $this->assertSame('rolled_back', DB::connection('workbook_staging')->table('import_runs')->value('status'));
        $run = $this->import();
        DB::connection('workbook_staging')->table('data_issues')->update(['resolution' => 'Reviewer draft']);
        $this->expectException(RuntimeException::class);
        (new StagingImporter)->rollback($run['id']);
    }

    public function test_updated_import_rolls_back_without_losing_original_records(): void
    {
        $this->import();
        $before = (new StagingImporter)->snapshot();
        $data = $this->payload();
        $data['indicators'][0]['meaning_ms'] = 'Penerangan dikemas kini';
        $run = $this->import($data);
        $this->assertFalse($run['unchanged']);
        (new StagingImporter)->rollback($run['id']);
        $this->assertSame($before, (new StagingImporter)->snapshot());
    }

    public function test_year_is_part_of_identity_and_missing_source_records_are_retained(): void
    {
        $this->import();
        $data = $this->payload();
        $data['metadata']['evaluation_year'] = 2026;
        $this->import($data);
        $this->assertSame(6, Indicator::count());
        $data = $this->payload();
        array_pop($data['initiatives']);
        array_pop($data['indicators']);
        $data['summary']['indicators'] = 2;
        $data['summary']['associations'] = 4;
        $data['summary']['unique_initiatives'] = 2;
        $data['summary']['domains_with_primary_indicators'] = 2;
        $data['summary']['domains'][6] = ['domain' => 'infrastructure', 'indicators' => 0, 'associations' => 0, 'unique_initiatives' => 0];
        $result = $this->import($data);
        $this->assertNotEmpty(array_filter($result['warnings'], fn ($warning) => str_contains($warning, 'absent')));
        $this->assertFalse(Indicator::where('number', 10)->where('evaluation_year', 2025)->first()->in_current_source);
        $this->assertTrue(Indicator::where('number', 10)->where('evaluation_year', 2026)->first()->in_current_source);
    }

    public function test_changed_high_issue_reopens_but_unchanged_resolution_is_preserved(): void
    {
        $this->import();
        $db = DB::connection('workbook_staging');
        $db->table('data_issues')->update(['status' => 'resolved', 'resolution' => 'Confirmed', 'resolved_by' => 'Reviewer', 'resolved_at' => now()]);
        $data = $this->payload();
        $data['metadata']['source_sha256'] = str_repeat('b', 64);
        $this->import($data);
        $this->assertSame('resolved', $db->table('data_issues')->value('status'));
        $data['data_issues'][0]['details_ms'] = 'New source conflict';
        $this->import($data);
        $this->assertSame('open', $db->table('data_issues')->value('status'));
        $this->assertNull($db->table('data_issues')->value('resolution'));
    }

    public function test_platform_names_and_unsafe_schemes_are_not_links(): void
    {
        $data = $this->payload();
        $data['initiatives'][1]['platform_ms'] = 'javascript:alert(1)';
        $data['initiatives'][3]['platform_ms'] = 'https://example.com/verified-later';
        $this->import($data);
        $db = DB::connection('workbook_staging');
        $this->assertNull($db->table('initiatives')->where('source_id', '1.10')->value('candidate_url'));
        $this->assertNull($db->table('initiatives')->where('source_id', '10.1')->value('candidate_url'));
        $this->assertSame('https://example.com/verified-later', $db->table('initiatives')->where('source_id', '9.1')->value('candidate_url'));
        $this->assertSame(0, $db->table('initiatives')->where('url_verified', true)->count());
    }

    public function test_import_does_not_change_public_indicator_pages_or_publish_private_data(): void
    {
        $before = [];
        $paths = ['/domains', '/intelligent-traffic-light', '/ratings', '/initiatives'];
        foreach (WorkbookPayload::DOMAINS as $domain) {
            $paths[] = '/smart-'.$domain;
        }
        foreach ($paths as $path) {
            $before[$path] = $this->get($path)->assertOk()->getContent();
        }
        $this->import();
        foreach ($paths as $path) {
            $response = $this->get($path)->assertOk()->assertDontSee('PRIVATE NOTE')->assertDontSee('92 vs 34');
            $this->assertSame($before[$path], $response->getContent(), 'Phase C changed '.$path);
        }
    }
}
