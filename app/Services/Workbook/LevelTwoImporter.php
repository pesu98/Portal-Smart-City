<?php

namespace App\Services\Workbook;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

/** Additive import: existing Level 1 rows and publication decisions are never updated. */
class LevelTwoImporter
{
    private function json($data): string
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    public function run(array $data, bool $dryRun = true): array
    {
        Validator::make($data, [
            'metadata.confirmed_level' => 'required|integer|in:2',
            'metadata.evaluation_year' => 'required|integer|in:2025',
            'metadata.source_sha256' => 'required|string|size:64',
            'metadata.source_file' => 'required|string',
            'indicators' => 'required|array|size:25',
            'indicators.*.number' => 'required|integer|between:11,35|distinct',
            'indicators.*.name_en' => 'required|string',
            'indicators.*.primary_domain' => 'required|in:'.implode(',', WorkbookPayload::DOMAINS),
            'indicators.*.calculated_value' => 'required|numeric|min:0',
            'indicators.*.reported_value' => 'nullable|numeric|min:0',
            'indicators.*.result_unit_ms' => 'required|string',
            'indicators.*.is_percentage' => 'required|boolean',
            'initiatives' => 'required|array|size:81',
            'initiatives.*.source_id' => ['required', 'string', 'distinct:strict', 'regex:/^\d+\.\d+$/'],
            'initiatives.*.indicator_number' => 'required|integer|between:11,35',
            'initiatives.*.domain' => 'required|in:'.implode(',', WorkbookPayload::DOMAINS),
            'initiatives.*.source_unique' => 'required|boolean',
            'initiatives.*.role' => 'required|in:Numerator,Rujukan,Penyebut,Penyebut sahaja,Tidak dikira',
            'supporting_data' => 'present|array',
        ])->validate();
        if (count(array_filter($data['initiatives'], fn ($r) => $r['source_unique'])) !== 77) {
            throw new RuntimeException('Workbook must contain 77 source-unique initiatives.');
        }
        $db = DB::connection('workbook_staging');

        return $db->transaction(function () use ($data, $dryRun, $db) {
            $year = $data['metadata']['evaluation_year'];
            $hash = hash('sha256', $this->json($data));
            $before = app(StagingImporter::class)->snapshot();
            $level = $db->table('rating_levels')->where('number', 2)->value('id');
            $existing = $db->table('indicators')->where('rating_level_id', $level)->where('evaluation_year', $year)->get();
            $last = $db->table('import_runs')->where('confirmed_level', 2)->where('status', 'level2_imported')->latest('id')->first();
            if ($last && $last->json_sha256 === $hash && $existing->count() === 25) {
                return ['unchanged' => true, 'dry_run' => $dryRun, 'indicators' => 25, 'associations' => 81];
            }
            if ($existing->where('is_published', true)->isNotEmpty()) {
                throw new RuntimeException('Changed published Level 2 data requires a reviewed revision before re-import.');
            }
            // Resolve SAME-system references as a graph, including forward references and cycles.
            // "Sebahagian" is not an identity claim and is deliberately not merged.
            $sources = collect($data['initiatives'])->keyBy('source_id');
            $legacy = $db->table('indicator_initiative as link')->join('indicators as i', 'i.id', '=', 'link.indicator_id')
                ->join('rating_levels as l', 'l.id', '=', 'i.rating_level_id')->where('l.number', 1)->where('i.evaluation_year', $year)
                ->pluck('link.initiative_id', 'link.source_id')->all();
            $edges = [];
            foreach ($sources as $id => $row) {
                $edges[$id] ??= [];
                foreach ($row['alias_targets'] as $target) {
                    if (! $sources->has($target) && ! array_key_exists($target, $legacy)) {
                        throw new RuntimeException('Unknown cross-reference '.$target);
                    }
                    $edges[$id][] = $target;
                    $edges[$target][] = $id;
                }
            }
            $canonical = [];
            $visited = [];
            foreach (array_keys($edges) as $start) {
                if (isset($visited[$start])) {
                    continue;
                }
                $queue = [$start];
                $component = [];
                while ($queue) {
                    $id = array_pop($queue);
                    if (isset($visited[$id])) {
                        continue;
                    }
                    $visited[$id] = true;
                    $component[] = $id;
                    foreach ($edges[$id] ?? [] as $target) {
                        $queue[] = $target;
                    }
                }
                $oldIds = array_unique(array_filter(array_map(fn ($id) => $legacy[$id] ?? null, $component)));
                if (count($oldIds) > 1) {
                    throw new RuntimeException('Conflicting existing systems: '.implode(', ', $component));
                }
                $candidates = array_values(array_filter($component, fn ($id) => ($sources[$id]['source_unique'] ?? false)));
                usort($candidates, fn ($a, $b) => explode('.', $a) <=> explode('.', $b));
                $identity = $oldIds ? ['existing' => reset($oldIds)] : ['source' => $candidates[0] ?? throw new RuntimeException('No unique source for '.$start)];
                foreach ($component as $id) {
                    if ($sources->has($id)) {
                        $canonical[$id] = $identity;
                    }
                }
            }
            $newSources = array_values(array_unique(array_filter(array_column($canonical, 'source'))));
            $result = ['unchanged' => false, 'dry_run' => $dryRun, 'indicators' => 25, 'associations' => 81,
                'source_unique' => 77, 'new_unique_systems' => count($newSources), 'supporting_blocks' => count($data['supporting_data'])];
            if ($dryRun) {
                return $result;
            }
            $level ??= $db->table('rating_levels')->insertGetId(['number' => 2, 'name_en' => 'Developing Smart City']);
            $scope = ['rating_level_id' => $level, 'evaluation_year' => $year];
            $oldIndicatorIds = $db->table('indicators')->where($scope)->pluck('id');
            $db->table('indicator_initiative')->whereIn('indicator_id', $oldIndicatorIds)->update(['in_current_source' => false]);
            foreach (['indicators', 'initiatives', 'supporting_data'] as $table) {
                $db->table($table)->where($scope)->update(['in_current_source' => false]);
            }
            $save = function ($table, $key, $values) use ($db) {
                $db->table($table)->updateOrInsert($key, $values);

                return $db->table($table)->where($key)->value('id');
            };
            $ids = [];
            foreach ($data['indicators'] as $row) {
                $values = array_intersect_key($row, array_flip(['name_en', 'primary_domain', 'iso_category', 'source_department_ms', 'numerator', 'numerator_unit_ms', 'denominator', 'denominator_unit_ms', 'calculation_type', 'iso_reference_ms', 'meaning_ms', 'source_check_ms', 'internal_notes_ms', 'calculated_value', 'reported_value', 'is_percentage', 'result_unit_ms', 'result_multiplier', 'result_tolerance', 'verification_status']));
                $values += ['calculated_percent' => $row['is_percentage'] ? $row['calculated_value'] : null,
                    'reported_percent' => $row['is_percentage'] ? $row['reported_value'] : null,
                    'is_published' => false, 'in_current_source' => true,
                    'provenance' => $this->json($row['provenance'] + ['cached_result' => $row['cached_result'], 'source_sha256' => $data['metadata']['source_sha256']])];
                $id = $save('indicators', $scope + ['number' => $row['number']], $values);
                $ids[$row['number']] = $id;
                $db->table('indicator_domains')->where('indicator_id', $id)->delete();
                foreach ($row['secondary_domains'] as $domain) {
                    $save('indicator_domains', ['indicator_id' => $id, 'domain' => $domain], []);
                }
            }
            $systemIds = [];
            foreach ($newSources as $sourceId) {
                $row = $sources[$sourceId];
                $values = array_intersect_key($row, array_flip(['domain', 'name_ms', 'description_ms', 'agency_ms', 'type_ms', 'scale_ms', 'platform_ms']));
                $values += ['candidate_url' => null, 'url_verified' => false, 'is_published' => false, 'in_current_source' => true, 'provenance' => $this->json($row['provenance'])];
                $systemIds[$sourceId] = $save('initiatives', $scope + ['source_id' => $sourceId], $values);
            }
            foreach ($sources as $sourceId => $row) {
                $identity = $canonical[$sourceId];
                $save('indicator_initiative', ['indicator_id' => $ids[$row['indicator_number']], 'source_id' => $sourceId], [
                    'initiative_id' => $identity['existing'] ?? $systemIds[$identity['source']],
                    'domain' => $row['domain'], 'role' => $row['role'], 'source_unique' => $row['source_unique'],
                    'cross_reference_ms' => $row['cross_reference_ms'], 'mapping_status' => 'explicit_alias',
                    'is_published' => false, 'in_current_source' => true, 'source_record' => $this->json($row),
                ]);
            }
            foreach ($data['supporting_data'] as $block) {
                $id = $save('supporting_data', $scope + ['source_key' => $block['source_key']], [
                    'title_ms' => $block['title_ms'], 'cells' => $this->json($block['cells']), 'internal_notes' => $this->json($block['internal_notes']),
                    'is_published' => false, 'in_current_source' => true,
                ]);
                foreach ($block['indicator_numbers'] as $number) {
                    $save('supporting_data_indicator', ['supporting_data_id' => $id, 'indicator_id' => $ids[$number]], []);
                }
            }
            $db->table('import_runs')->insert([
                'source_file' => $data['metadata']['source_file'], 'source_sha256' => $data['metadata']['source_sha256'], 'json_sha256' => $hash,
                'confirmed_level' => 2, 'evaluation_year' => $year, 'source_title' => 'Level 2: Indikator 11–35',
                'level_confirmation' => 'Owner: Level 2 is cumulative; source level is starting level.', 'status' => 'level2_imported',
                'before_snapshot' => $this->json($before), 'after_snapshot' => $this->json(app(StagingImporter::class)->snapshot()),
                'warnings' => $this->json(['Ind 32 and 35: source discrepancy retained. No Semakan Data sheet imported.']),
                'created_at' => now(), 'updated_at' => now(),
            ]);

            return $result;
        });
    }
}
