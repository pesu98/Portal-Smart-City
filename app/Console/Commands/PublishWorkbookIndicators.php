<?php

namespace App\Console\Commands;

use App\Services\Workbook\PublishAssessment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PublishWorkbookIndicators extends Command
{
    protected $signature = 'indicators:publish {--dry-run : Show eligible and blocked records without changing data}';

    protected $description = 'Publish the configured, owner-approved workbook assessment while preserving verification holds';

    public function handle(PublishAssessment $publisher): int
    {
        $directory = storage_path('app/private/workbook');
        File::ensureDirectoryExists($directory);
        $log = $directory.'/publication-'.Str::uuid().'.json';
        // Ensure an audit destination is writable before mutating the database.
        File::put($log, json_encode(['state' => 'started', 'at' => now()->toIso8601String()]));
        $result = $publisher->run((bool) $this->option('dry-run'));
        File::put($log, json_encode(['state' => 'complete', 'at' => now()->toIso8601String()] + $result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->info(($result['dry_run'] ? 'Eligible: ' : 'Published: ').implode(', ', $result['eligible']));
        foreach ($result['blocked'] as $blocked) {
            $this->warn('Held '.$blocked['number'].': '.$blocked['reason']);
        }
        $this->line('Private audit: '.$log);

        return self::SUCCESS;
    }
}
