<?php

namespace App\Services\Workbook;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StagingImporter
{
    public const TABLES = ['rating_levels', 'indicators', 'indicator_domains', 'initiatives', 'indicator_initiative', 'supporting_data', 'supporting_data_indicator', 'data_issues', 'data_issue_indicator'];

    public function connection(): Connection
    {
        // No command option can redirect imports to the portal database.
        return DB::connection('workbook_staging');
    }

    public function snapshot(): array
    {
        $snapshot = [];
        foreach (self::TABLES as $table) {
            $snapshot[$table] = $this->connection()->table($table)->orderBy('id')->get()->map(fn ($row) => (array) $row)->all();
        }

        return $snapshot;
    }

    private function save(string $table, array $key, array $values): int
    {
        $query = $this->connection()->table($table)->where($key);
        if ($id = $query->value('id')) {
            $query->update($values);

            return $id;
        }

        return $this->connection()->table($table)->insertGetId($key + $values);
    }

    private function json(mixed $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    public function warnings(array $data): array
    {
        $warnings = ['Source level title is preserved; confirmed level is '.$data['metadata']['confirmed_level'].'. No assessment achievement is inferred.'];
        foreach ($data['initiatives'] as $link) {
            if ($link['canonical_source_id'] === null) {
                $warnings[] = 'Unresolved canonical mapping: '.$link['source_id'].' ('.$link['cross_reference_ms'].').';
            }
        }
        foreach ($data['data_issues'] as $issue) {
            if ($issue['priority'] === 'high') {
                $warnings[] = 'High issue '.$issue['source_key'].' blocks publication for indicators '.implode(', ', $issue['indicator_numbers']).'.';
            }
        }

        return $warnings;
    }

    public function import(array $data, string $jsonHash): array
    {
        return $this->connection()->transaction(function () use ($data, $jsonHash) {
            $db = $this->connection();
            $before = $this->snapshot();
            $last = $db->table('import_runs')->where('status', 'imported')->orderByDesc('id')->first();
            if ($last && $last->json_sha256 === $jsonHash && json_decode($last->after_snapshot, true) === $before) {
                return ['id' => $last->id, 'unchanged' => true, 'warnings' => json_decode($last->warnings, true)];
            }
            // Stage changes only; never overwrite published content through re-import.
            foreach (['indicators', 'initiatives', 'indicator_initiative', 'supporting_data'] as $table) {
                if ($db->table($table)->where('is_published', true)->exists()) {
                    throw new RuntimeException('Published staging records exist. Re-import requires a separately reviewed revision.');
                }
            }
            $meta = $data['metadata'];
            $titles = [1 => 'Smart City Early Adopter', 2 => 'Developing Smart City', 3 => 'Leading Smart City', 4 => 'Visionary Smart City'];
            $level = $this->save('rating_levels', ['number' => $meta['confirmed_level']], ['name_en' => $titles[$meta['confirmed_level']]]);
            $scope = ['rating_level_id' => $level, 'evaluation_year' => $meta['evaluation_year']];
            $warnings = $this->warnings($data);
            $oldIds = $db->table('indicators')->where($scope)->pluck('id');
            $db->table('indicator_initiative')->whereIn('indicator_id', $oldIds)->update(['in_current_source' => false]);
            foreach (['indicators', 'initiatives', 'supporting_data'] as $table) {
                $db->table($table)->where($scope)->update(['in_current_source' => false]);
            }
            $indicators = [];
            $calculator = new WorkbookPayload;
            foreach ($data['indicators'] as $row) {
                $values = array_intersect_key($row, array_flip(['name_en', 'primary_domain', 'iso_category', 'source_department_ms', 'numerator', 'numerator_unit_ms', 'denominator', 'denominator_unit_ms', 'calculation_type', 'iso_reference_ms', 'meaning_ms', 'source_check_ms', 'internal_notes_ms']));
                $values += $calculator->percentages($row);
                $values += ['is_published' => false, 'in_current_source' => true, 'provenance' => $this->json($row['provenance'] + ['cached_fraction' => $row['cached_fraction'], 'source_sha256' => $meta['source_sha256']])];
                $id = $this->save('indicators', $scope + ['number' => $row['number']], $values);
                $indicators[$row['number']] = $id;
                $db->table('indicator_domains')->where('indicator_id', $id)->delete();
                foreach (array_unique($row['secondary_domains']) as $domain) {
                    $this->save('indicator_domains', ['indicator_id' => $id, 'domain' => $domain], []);
                }
            }
            $initiatives = [];
            foreach ($data['initiatives'] as $row) {
                if (! $row['source_unique']) {
                    continue;
                }
                $values = array_intersect_key($row, array_flip(['domain', 'name_ms', 'description_ms', 'agency_ms', 'type_ms', 'scale_ms', 'platform_ms']));
                $url = $row['platform_ms'];
                $validUrl = is_string($url) && filter_var($url, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true);
                $values += ['candidate_url' => $validUrl ? $url : null, 'url_verified' => false, 'is_published' => false, 'in_current_source' => true, 'provenance' => $this->json($row['provenance'])];
                $initiatives[$row['source_id']] = $this->save('initiatives', $scope + ['source_id' => $row['source_id']], $values);
            }
            foreach ($data['initiatives'] as $row) {
                $this->save('indicator_initiative', ['indicator_id' => $indicators[$row['indicator_number']], 'source_id' => $row['source_id']], [
                    'initiative_id' => $row['canonical_source_id'] === null ? null : $initiatives[$row['canonical_source_id']],
                    'domain' => $row['domain'], 'role' => $row['role'], 'source_unique' => $row['source_unique'],
                    'cross_reference_ms' => $row['cross_reference_ms'], 'mapping_status' => $row['canonical_source_id'] === null ? 'unresolved' : ($row['source_unique'] ? 'canonical' : 'explicit_alias'),
                    'is_published' => false, 'in_current_source' => true, 'source_record' => $this->json($row),
                ]);
            }
            foreach ($data['supporting_data'] as $row) {
                $id = $this->save('supporting_data', $scope + ['source_key' => $row['source_key']], [
                    'title_ms' => $row['title_ms'], 'cells' => $this->json($row['cells']), 'internal_notes' => $this->json($row['internal_notes']), 'is_published' => false, 'in_current_source' => true,
                ]);
                $db->table('supporting_data_indicator')->where('supporting_data_id', $id)->delete();
                foreach (array_unique($row['indicator_numbers']) as $number) {
                    $this->save('supporting_data_indicator', ['supporting_data_id' => $id, 'indicator_id' => $indicators[$number]], []);
                }
            }
            foreach ($data['data_issues'] as $row) {
                $key = $scope + ['source_key' => $row['source_key']];
                $values = array_intersect_key($row, array_flip(['priority', 'title_ms', 'details_ms', 'suggestion_ms']));
                $existing = $db->table('data_issues')->where($key)->first();
                $changed = ! $existing;
                foreach ($values as $field => $value) {
                    $changed = $changed || $value !== $existing?->$field;
                }
                if ($existing) {
                    $previousLinks = $db->table('data_issue_indicator')->where('data_issue_id', $existing->id)->orderBy('indicator_id')->pluck('indicator_id')->all();
                    $nextLinks = array_values(array_unique(array_map(fn ($number) => $indicators[$number], $row['indicator_numbers'])));
                    sort($nextLinks);
                    $changed = $changed || $previousLinks !== $nextLinks;
                }
                if ($changed) {
                    $values += ['status' => 'open', 'resolution' => null, 'resolved_at' => null, 'resolved_by' => null];
                }
                $values['provenance'] = $this->json($row['provenance']);
                $id = $this->save('data_issues', $key, $values);
                $db->table('data_issue_indicator')->where('data_issue_id', $id)->delete();
                foreach (array_unique($row['indicator_numbers']) as $number) {
                    $this->save('data_issue_indicator', ['data_issue_id' => $id, 'indicator_id' => $indicators[$number]], []);
                }
            }
            foreach (['indicators', 'initiatives', 'supporting_data'] as $table) {
                $missing = $db->table($table)->where($scope)->where('in_current_source', false)->count();
                if ($missing) {
                    $warnings[] = "$missing $table records absent from this import were retained and marked outside the current source.";
                }
            }
            // A matching arithmetic result is not a cleared evidence review.
            foreach ($indicators as $id) {
                if ($db->table('data_issue_indicator')->join('data_issues', 'data_issues.id', '=', 'data_issue_indicator.data_issue_id')->where('indicator_id', $id)->where('status', 'open')->exists()) {
                    $db->table('indicators')->where('id', $id)->where('verification_status', 'arithmetic_matches')->update(['verification_status' => 'under_verification']);
                }
            }
            $after = $this->snapshot();
            $run = $db->table('import_runs')->insertGetId([
                'source_file' => $meta['source_file'], 'source_sha256' => $meta['source_sha256'], 'json_sha256' => $jsonHash,
                'confirmed_level' => $meta['confirmed_level'], 'evaluation_year' => $meta['evaluation_year'],
                'source_title' => $meta['source_title'], 'level_confirmation' => $meta['level_confirmation'],
                'status' => 'imported', 'before_snapshot' => $this->json($before), 'after_snapshot' => $this->json($after),
                'warnings' => $this->json($warnings), 'created_at' => now(), 'updated_at' => now(),
            ]);

            return ['id' => $run, 'unchanged' => false, 'warnings' => $warnings];
        });
    }

    public function rollback(int $runId): void
    {
        $this->connection()->transaction(function () use ($runId) {
            $db = $this->connection();
            $run = $db->table('import_runs')->where('status', 'imported')->orderByDesc('id')->first();
            if (! $run || $run->id !== $runId || json_decode($run->after_snapshot, true) !== $this->snapshot()) {
                throw new RuntimeException('Only the latest unchanged import can be rolled back. Later edits/reviews must be preserved.');
            }
            foreach (array_reverse(self::TABLES) as $table) {
                $db->table($table)->delete();
            }
            foreach (json_decode($run->before_snapshot, true, 512, JSON_THROW_ON_ERROR) as $table => $rows) {
                foreach ($rows as $row) {
                    $db->table($table)->insert($row);
                }
            }
            $db->table('import_runs')->where('id', $runId)->update(['status' => 'rolled_back', 'updated_at' => now()]);
        });
    }
}
