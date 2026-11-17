<?php

namespace Tests\Feature;

use App\Services\Workbook\IndicatorDetail;
use App\Services\Workbook\IndicatorList;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WorkbookLevelTwoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.connections.workbook_staging' => ['driver' => 'sqlite', 'database' => ':memory:', 'foreign_key_constraints' => true],
            'workbook.sources.ratings' => 'workbook', 'workbook.sources.indicator_details' => 'workbook']);
        DB::purge('workbook_staging');
        foreach (glob(database_path('migrations/workbook_staging/*.php')) as $file) {
            (require $file)->up();
        }
        $db = DB::connection('workbook_staging');
        $db->table('rating_levels')->insert([['id' => 7, 'number' => 1, 'name_en' => 'Level 1'], ['id' => 9, 'number' => 2, 'name_en' => 'Level 2']]);
        foreach ([1, 9, 12, 19, 35] as $number) {
            $db->table('indicators')->insert([
                'id' => $number, 'rating_level_id' => $number <= 10 ? 7 : 9, 'evaluation_year' => 2025,
                'number' => $number, 'name_en' => 'Indicator '.$number, 'primary_domain' => 'governance', 'iso_category' => 'GVN',
                'calculation_type' => 'ratio', 'calculated_percent' => $number <= 10 ? '84.21' : null,
                'calculated_value' => $number > 10 ? ($number === 19 ? '0.00' : '119.19') : null,
                'reported_value' => $number === 35 ? '494.54' : null, 'result_unit_ms' => $number === 19 ? 'Jam downtime' : 'Purata hari per permit',
                'is_percentage' => $number <= 10, 'verification_status' => 'under_verification',
                'is_published' => $number !== 9, 'in_current_source' => true, 'provenance' => '{}',
            ]);
        }
    }

    protected function tearDown(): void
    {
        DB::purge('workbook_staging');
        parent::tearDown();
    }

    public function test_cumulative_levels_reuse_existing_rows_and_withhold_unpublished_measurements(): void
    {
        $list = app(IndicatorList::class);
        $this->assertSame([1, 9], $list->records(true, 1)->pluck('number')->all());
        $this->assertSame([1, 9, 12, 19, 35], $list->records(true, 2)->pluck('number')->all());
        $this->assertSame([1, 12, 19, 35], $list->records(false, 2)->pluck('number')->all());
        $held = $list->catalogue(false, 2)->firstWhere('number', 9);
        $this->assertTrue($held->detail_withheld);
        $this->assertNull($held->measurementValue());
        $this->assertSame($list->records(false, 1)->first()->id, $list->records(false, 2)->first()->id);
        $this->get('/indicators/9')->assertNotFound();
        $response = $this->get('/ratings?level=2')->assertOk();
        $panels = $response->viewData('panels');
        $this->assertSame(35, $panels[2]['workbookAssessment']['required']);
        $this->assertCount(1, $panels[1]['workbookAssessment']['records']);
        $this->assertCount(5, $panels[2]['workbookAssessment']['records']);
    }

    public function test_non_percentage_units_reported_values_and_zero_are_preserved(): void
    {
        $data = app(IndicatorDetail::class)->forNumber(35);
        $this->assertSame('119.19 Purata hari per permit', $data['indicator']->measurementLabel());
        $this->assertSame('494.54 Purata hari per permit', $data['indicator']->measurementLabel(true));
        $this->get('/indicators/35')->assertOk()->assertSee('119.19 Purata hari per permit')->assertDontSee('119.19%');
        $zero = app(IndicatorDetail::class)->forNumber(19)['indicator'];
        $this->assertSame('0.00 Jam downtime', $zero->measurementLabel());
        $this->assertFalse($zero->measurementIsPercentage());
        $this->assertNull($zero->measurementLabel(true));
        $this->assertSame('84.21%', app(IndicatorDetail::class)->forNumber(1)['indicator']->measurementLabel());
    }
}
