<?php

namespace App\Console\Commands;

use App\Services\Workbook\StagingImporter;
use Illuminate\Console\Command;
use Throwable;

class RollbackWorkbookImport extends Command
{
    protected $signature = 'indicators:rollback {run : Latest unchanged staging import ID}';

    protected $description = 'Restore the previous staging snapshot; refuses to overwrite later reviews';

    public function handle(StagingImporter $importer): int
    {
        try {
            $importer->rollback((int) $this->argument('run'));
            $this->info('Staging snapshot restored. Import audit record retained.');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}
