<?php

namespace App\Services\Workbook;

use App\Models\Workbook\Indicator;
use Illuminate\Support\Facades\DB;

/** Read-only master projection. Import, review and publication still operate on stored rows. */
class MasterCatalog
{
    private array $levelIds = [];

    public function matches(Indicator $indicator, string $kind = 'indicators'): bool
    {
        $meta = $indicator->number >= 11 ? config('workbook_level2.metadata', []) : config('workbook_'.$kind.'.metadata', []);
        if (! isset($meta['source_sha256'], $meta['confirmed_level'], $meta['evaluation_year'])) {
            return false;
        }
        $provenance = json_decode($indicator->getRawOriginal('provenance') ?? '{}', true);
        if (($provenance['source_sha256'] ?? null) !== $meta['source_sha256']
            || (int) $indicator->evaluation_year !== $meta['evaluation_year']) {
            return false;
        }
        $key = $indicator->getConnectionName().':'.$meta['confirmed_level'];
        $this->levelIds[$key] ??= DB::connection($indicator->getConnectionName())->table('rating_levels')
            ->where('number', $meta['confirmed_level'])->value('id');

        return (int) $indicator->rating_level_id === (int) $this->levelIds[$key];
    }

    public function indicator(Indicator $record): Indicator
    {
        $result = clone $record;
        $master = $this->indicatorMaster($record);
        // Only master fields are projected. Units, numbers, review and publication stay in DB.
        foreach (['name_en', 'primary_domain', 'iso_category', 'source_department_ms', 'iso_reference_ms', 'meaning_ms'] as $field) {
            if (array_key_exists($field, $master)) {
                $result->setAttribute($field, $master[$field]);
            }
        }

        return $result;
    }

    public function indicatorMaster(Indicator $record): array
    {
        $records = $record->number >= 11 ? config('workbook_level2.indicators', []) : config('workbook_indicators.records', []);

        return $this->matches($record) ? ($records[$record->number] ?? []) : [];
    }

    public function initiative(Indicator $indicator, string $sourceId, array $fallback): array
    {
        // Source IDs contain dots: array indexing is intentional, never config("...1.10").
        $records = $indicator->number >= 11 ? config('workbook_level2.initiatives', []) : config('workbook_initiatives.records', []);
        $master = $records[$sourceId] ?? null;
        if (! $this->matches($indicator, 'initiatives') || ! $master
            || $master['indicator_number'] !== (int) $indicator->number) {
            return $fallback;
        }

        return $master;
    }
}
