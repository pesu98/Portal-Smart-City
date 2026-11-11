<?php

namespace App\Services\Workbook;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class WorkbookPayload
{
    public const DOMAINS = ['governance', 'economy', 'living', 'people', 'mobility', 'environment', 'infrastructure'];

    public function read(string $path, int $level, int $year): array
    {
        if (! is_file($path) || filesize($path) > 20_000_000) {
            throw new InvalidArgumentException('JSON is missing or exceeds 20 MB.');
        }
        $data = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $this->validate($data, $level, $year);

        return $data;
    }

    public function validate(array $data, int $level, int $year): void
    {
        $rules = [
            'schema_version' => 'required|in:1', 'metadata' => 'required|array',
            'metadata.source_file' => 'required|string|max:255',
            'metadata.source_namespace' => 'required|in:mbip',
            'metadata.source_sha256' => ['required', 'regex:/^[a-f0-9]{64}$/'],
            'metadata.source_title' => 'required|string', 'metadata.level_confirmation' => 'required|string',
            'metadata.confirmed_level' => 'required|integer|between:1,4',
            'metadata.evaluation_year' => 'required|integer|between:2000,2100',
            'metadata.translated' => 'required|boolean', 'metadata.formula_count' => 'required|integer|min:0',
            'summary.indicators' => 'required|integer|min:1', 'summary.associations' => 'required|integer|min:0',
            'summary.unique_initiatives' => 'required|integer|min:0',
            'summary.domains_with_primary_indicators' => 'required|integer|between:0,7',
            'summary.domains' => 'required|array|size:7',
            'indicators' => 'required|array|min:1', 'initiatives' => 'present|array',
            'data_issues' => 'present|array', 'supporting_data' => 'present|array', 'formula_cache' => 'present|array',
            'indicators.*.number' => 'required|integer|min:1|distinct',
            'indicators.*.name_en' => 'required|string', 'indicators.*.primary_domain' => 'required|in:'.implode(',', self::DOMAINS),
            'indicators.*.secondary_domains' => 'present|array',
            'indicators.*.secondary_domains.*' => 'required|in:'.implode(',', self::DOMAINS),
            'indicators.*.iso_category' => 'required|string',
            'indicators.*.initiative_count' => 'required|integer|min:0',
            'indicators.*.calculation_type' => 'required|in:ratio,direct_percentage',
            'indicators.*.provenance' => 'required|array',
            'initiatives.*.source_id' => ['required', 'string', 'distinct:strict', 'regex:/^\d+\.\d+$/'],
            'initiatives.*.indicator_number' => 'required|integer|min:1',
            'initiatives.*.indicator_name_en' => 'required|string',
            'initiatives.*.domain' => 'required|in:'.implode(',', self::DOMAINS),
            'initiatives.*.source_unique' => 'required|boolean',
            'initiatives.*.canonical_source_id' => 'present|nullable|string',
            'initiatives.*.role' => 'required|in:Numerator,Rujukan,Tidak dikira,Penyebut sahaja',
            'initiatives.*.cross_reference_ms' => 'present|nullable|string',
            'initiatives.*.provenance' => 'required|array',
            'data_issues.*.source_key' => 'required|string|distinct:strict',
            'data_issues.*.priority' => 'required|in:high,medium,low',
            'data_issues.*.indicator_numbers' => 'required|array|min:1',
            'data_issues.*.provenance' => 'required|array',
            'supporting_data.*.source_key' => 'required|string|distinct:strict',
            'supporting_data.*.indicator_numbers' => 'required|array|min:1',
            'supporting_data.*.title_ms' => 'required|string',
            'supporting_data.*.cells' => 'required|array',
            'supporting_data.*.internal_notes' => 'present|array',
            'formula_cache.*.sheet' => 'required|string', 'formula_cache.*.cell' => 'required|string',
            'formula_cache.*.formula' => 'required|string', 'formula_cache.*.value' => 'required',
            'summary.domains.*.domain' => 'required|distinct|in:'.implode(',', self::DOMAINS),
        ];
        foreach (['numerator', 'denominator', 'cached_fraction', 'reported_fraction'] as $field) {
            $rules['indicators.*.'.$field] = ['present', 'nullable', 'string', 'regex:/^\d{1,16}(\.\d{1,18})?$/'];
        }
        foreach (['source_department_ms', 'numerator_unit_ms', 'denominator_unit_ms', 'iso_reference_ms', 'meaning_ms', 'internal_notes_ms', 'source_check_ms'] as $field) {
            $rules['indicators.*.'.$field] = 'present|nullable|string';
        }
        foreach (['name', 'description', 'agency', 'type', 'scale', 'platform'] as $field) {
            $rules['initiatives.*.'.$field.'_ms'] = 'present|nullable|string';
        }
        foreach (['title_ms', 'details_ms', 'suggestion_ms'] as $field) {
            $rules['data_issues.*.'.$field] = 'required|string';
        }
        Validator::make($data, $rules)->validate();
        $this->check($data['metadata']['confirmed_level'] === $level && $data['metadata']['evaluation_year'] === $year, 'Explicit level/year must match the reviewed JSON.');
        $this->check($data['metadata']['translated'] === false, 'Translated payload requires separate approval.');
        $this->check(count($data['formula_cache']) === $data['metadata']['formula_count'], 'Formula cache count mismatch.');
        $indicators = collect($data['indicators'])->keyBy('number');
        $initiatives = collect($data['initiatives']);
        $canonical = $initiatives->where('source_unique', true)->keyBy('source_id');
        $this->check($indicators->count() === $data['summary']['indicators'], 'Indicator summary mismatch.');
        $this->check($initiatives->count() === $data['summary']['associations'], 'Association summary mismatch.');
        $this->check($canonical->count() === $data['summary']['unique_initiatives'], 'Unique initiative summary mismatch.');
        $this->check($indicators->pluck('primary_domain')->unique()->count() === $data['summary']['domains_with_primary_indicators'], 'Primary domain summary mismatch.');
        foreach ($indicators as $indicator) {
            $this->check($initiatives->where('indicator_number', $indicator['number'])->count() === $indicator['initiative_count'], 'Initiative count mismatch for indicator '.$indicator['number']);
            $this->check(($indicator['calculation_type'] === 'direct_percentage') === ($indicator['numerator_unit_ms'] === 'liputan (%)'), 'Direct percentage must have its source coverage unit.');
            $fraction = $this->fraction($indicator);
            if ($fraction !== null) {
                $this->check($indicator['cached_fraction'] !== null, 'Calculated formula cache missing.');
                $this->check($fraction->minus($indicator['cached_fraction'])->abs()->isLessThanOrEqualTo('0.000000000001'), 'Formula cache differs from inputs for indicator '.$indicator['number']);
            }
        }
        foreach ($initiatives as $link) {
            $this->check($indicators->has($link['indicator_number']), 'Unknown linked indicator.');
            $this->check($indicators[$link['indicator_number']]['name_en'] === $link['indicator_name_en'], 'Linked indicator name mismatch.');
            $target = $link['canonical_source_id'];
            $this->check($target === null || $canonical->has($target), 'Canonical initiative must be a unique source record.');
            $this->check(! $link['source_unique'] || $target === $link['source_id'], 'Unique initiative must reference itself.');
            if (! $link['source_unique'] && $target !== null) {
                $this->check($link['cross_reference_ms'] === 'Sama dengan '.$target, 'Alias must match its explicit source reference.');
            }
        }
        foreach (array_merge($data['data_issues'], $data['supporting_data']) as $record) {
            foreach ($record['indicator_numbers'] as $number) {
                $this->check(is_int($number) && $indicators->has($number), 'Unknown issue/supporting-data indicator.');
            }
        }
        foreach ($data['summary']['domains'] as $domain) {
            $this->check($indicators->where('primary_domain', $domain['domain'])->count() === $domain['indicators'] && $initiatives->where('domain', $domain['domain'])->count() === $domain['associations'] && $canonical->where('domain', $domain['domain'])->count() === $domain['unique_initiatives'], 'Domain reconciliation failed: '.$domain['domain']);
        }
    }

    public function fraction(array $indicator): ?BigDecimal
    {
        if ($indicator['numerator'] === null) {
            return null;
        }
        if ($indicator['calculation_type'] === 'direct_percentage') {
            return BigDecimal::of($indicator['numerator']);
        }
        if ($indicator['denominator'] === null || BigDecimal::of($indicator['denominator'])->isZero()) {
            return null;
        }

        return BigDecimal::of($indicator['numerator'])->dividedBy($indicator['denominator'], 18, RoundingMode::HalfUp);
    }

    public function percentages(array $indicator): array
    {
        $calculated = $this->fraction($indicator) === null ? null : ($indicator['calculation_type'] === 'direct_percentage'
            ? BigDecimal::of($indicator['numerator'])->multipliedBy(100)->toScale(2, RoundingMode::HalfUp)
            : BigDecimal::of($indicator['numerator'])->multipliedBy(100)->dividedBy($indicator['denominator'], 2, RoundingMode::HalfUp));
        $reported = $indicator['reported_fraction'] === null ? null : BigDecimal::of($indicator['reported_fraction'])->multipliedBy(100)->stripTrailingZeros();

        return [
            'calculated_percent' => $calculated === null ? null : (string) $calculated,
            'reported_percent' => $reported === null ? null : (string) $reported,
            'verification_status' => $calculated === null || $reported === null ? 'data_pending' : ($calculated->isEqualTo($reported->toScale(2, RoundingMode::HalfUp)) ? 'arithmetic_matches' : 'mismatch'),
        ];
    }

    private function check(bool $condition, string $message): void
    {
        if (! $condition) {
            throw new InvalidArgumentException($message);
        }
    }
}
