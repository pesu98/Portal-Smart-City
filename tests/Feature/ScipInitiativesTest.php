<?php

namespace Tests\Feature;

use App\Services\InitiativeCatalog;
use Tests\TestCase;

class ScipInitiativesTest extends TestCase
{
    public function test_scip_catalog_counts_and_categories_are_derived_from_imported_records(): void
    {
        config(['initiative_catalog.source' => 'scip']);

        $catalog = app(InitiativeCatalog::class);
        $summary = $catalog->summary();

        $this->assertSame(29, $summary['total']);
        $this->assertSame(19, $summary['completed']);
        $this->assertSame(6, $summary['ongoing']);
        $this->assertSame(4, $summary['not_started']);
        $this->assertSame(65.5, $summary['completion_rate']);
        $this->assertSame(['SG' => 7, 'SE' => 3, 'SP' => 1, 'SL' => 4, 'SM' => 6, 'SEnv' => 5, 'SD' => 3], $summary['by_category']);
        $this->assertCount(7, $catalog->categories());
        $this->assertCount(50, $catalog->all()->flatMap(fn (array $initiative) => $initiative['komponen']));
    }

    public function test_public_listing_renders_all_records_but_only_full_records_have_detail_pages(): void
    {
        config(['initiative_catalog.source' => 'scip']);

        $listing = $this->get('/initiatives')->assertOk();
        $this->assertSame(29, substr_count($listing->getContent(), 'class="il-card"'));
        $listing->assertSee('ParkMax@MBIP Smart Parking')->assertSee('View Details');
        $listing->assertSee('29 inisiatif')->assertSee('19 telah dilaksanakan')->assertSee('6 sedang dilaksanakan')
            ->assertSee('4 belum dilaksanakan')->assertSee('65.5% siap');
        $this->assertStringContainsString('Iskandar Puteri Command Centre (IPCC) 2.0', $listing->getContent());

        $catalog = app(InitiativeCatalog::class);
        $detail = $catalog->all()->firstWhere('id', 'SG1');
        $this->get('/inisiatif/'.$detail['slug'])->assertOk()->assertSee($detail['nama']);

        $listOnly = $catalog->all()->firstWhere('paparan', 'senarai_status');
        $this->get('/inisiatif/'.$listOnly['slug'])->assertNotFound();

        foreach (['SG1', 'SEnv1', 'SEnv3'] as $id) {
            $item = $catalog->all()->firstWhere('id', $id);
            $response = $this->get('/inisiatif/'.$item['slug'])->assertOk();
            if ($item['pautan_url']) {
                $response->assertDontSee($item['pautan_url']);
            }
        }
    }
}
