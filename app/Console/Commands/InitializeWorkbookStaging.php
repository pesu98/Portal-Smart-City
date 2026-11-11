<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InitializeWorkbookStaging extends Command
{
    protected $signature = 'indicators:staging-init';

    protected $description = 'Create and migrate the isolated private SQLite workbook staging database';

    public function handle(): int
    {
        $path = config('database.connections.workbook_staging.database');
        File::ensureDirectoryExists(dirname($path));
        if (! is_file($path)) {
            touch($path);
        }
        $this->info('Staging only: '.$path);

        return $this->call('migrate', ['--database' => 'workbook_staging', '--path' => 'database/migrations/workbook_staging', '--force' => true]);
    }
}
