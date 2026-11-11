<?php

namespace App\Console\Commands;

use App\Services\Workbook\StagingImporter;
use App\Services\Workbook\WorkbookPayload;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Throwable;

class ImportWorkbookIndicators extends Command
{
    protected $signature = 'indicators:import {file : Reviewed JSON from the external converter} {--level= : Explicitly confirmed level} {--year= : Evaluation year} {--dry-run : Validate only; no database writes}';

    protected $description = 'Validate/import unpublished indicator records into the isolated staging connection';

    public function handle(WorkbookPayload $reader, StagingImporter $importer): int
    {
        try {
            if (! preg_match('/^[1-4]$/', (string) $this->option('level')) || ! preg_match('/^(20\d\d|2100)$/', (string) $this->option('year'))) {
                throw new \InvalidArgumentException('Provide explicit --level=1..4 and --year=YYYY. No default level is inferred.');
            }
            $data = $reader->read($this->argument('file'), (int) $this->option('level'), (int) $this->option('year'));
            $hash = hash_file('sha256', $this->argument('file'));
            $this->table(['Indicators', 'Source associations', 'Unique-marked initiatives', 'Issues', 'Support blocks'], [[count($data['indicators']), count($data['initiatives']), collect($data['initiatives'])->where('source_unique', true)->count(), count($data['data_issues']), count($data['supporting_data'])]]);
            $this->table(['No.', 'Calculated %', 'Reported %', 'Arithmetic check'], array_map(function ($row) use ($reader) {
                $percent = $reader->percentages($row);

                return [$row['number'], $percent['calculated_percent'] ?? 'Data pending', $percent['reported_percent'] ?? 'Data pending', $percent['verification_status']];
            }, $data['indicators']));
            if ($this->option('dry-run')) {
                foreach ($importer->warnings($data) as $warning) {
                    $this->warn($warning);
                }
                $this->info('Dry-run passed. No database connection or database writes used.');
                $this->log(['event' => 'dry-run', 'json_sha256' => $hash]);

                return self::SUCCESS;
            }
            $result = $importer->import($data, $hash);
            foreach ($result['warnings'] as $warning) {
                $this->warn($warning);
            }
            $this->info(($result['unchanged'] ? 'Unchanged; reused import ' : 'Imported unpublished staging batch ').$result['id']);
            $this->log(['event' => $result['unchanged'] ? 'unchanged' : 'imported', 'run_id' => $result['id'], 'json_sha256' => $hash]);

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error($e->getMessage());
            $this->log(['event' => 'failed', 'error' => $e->getMessage()]);

            return self::FAILURE;
        }
    }

    private function log(array $entry): void
    {
        $directory = storage_path('app/private/workbook');
        File::ensureDirectoryExists($directory);
        File::append($directory.'/import.log', json_encode(['at' => now()->toIso8601String(), 'environment' => app()->environment()] + $entry, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR).PHP_EOL);
    }
}
