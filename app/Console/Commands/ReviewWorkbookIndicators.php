<?php

namespace App\Console\Commands;

use App\Models\Workbook\Indicator;
use App\Services\Workbook\StagingImporter;
use App\Services\Workbook\WorkbookPayload;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ReviewWorkbookIndicators extends Command
{
    protected $signature = 'indicators:review {--level= : Confirmed level} {--year= : Evaluation year}';

    protected $description = 'Write an INTERNAL review table from the imported staging database';

    public function handle(StagingImporter $importer): int
    {
        $db = $importer->connection();
        $level = $db->table('rating_levels')->where('number', $this->option('level'))->value('id');
        $scope = ['rating_level_id' => $level, 'evaluation_year' => (int) $this->option('year')];
        $records = Indicator::where($scope)->orderBy('number')->get();
        if ($records->isEmpty()) {
            $this->error('No staging indicators for this level/year.');

            return self::FAILURE;
        }
        $headers = ['No.', 'Indicator', 'Numerator / Denominator', 'Calculated %', 'Reported %', 'Verification', 'Open issues', 'Publication'];
        $rows = [];
        foreach ($records as $indicator) {
            $issues = $db->table('data_issues')->join('data_issue_indicator', 'data_issues.id', '=', 'data_issue_indicator.data_issue_id')
                ->where('indicator_id', $indicator->id)->where('status', 'open')->orderBy('data_issues.id')->get();
            $measure = $indicator->calculation_type === 'direct_percentage'
                ? ($indicator->calculated_percent ?? 'Unknown').'% coverage (raw '.($indicator->numerator ?? 'missing').'); population '.($indicator->denominator ?? 'missing').'; direct percentage'
                : ($indicator->numerator ?? 'missing').' '.$indicator->numerator_unit_ms.' / '.($indicator->denominator ?? 'missing').' '.$indicator->denominator_unit_ms;
            $rows[] = [$indicator->number, $indicator->name_en, $measure, $indicator->calculated_percent ?? 'Data pending', $indicator->reported_percent ?? 'Data pending', $indicator->verification_status,
                $issues->map(fn ($issue) => '#'.$issue->source_key.' '.$issue->priority.': '.$issue->title_ms)->implode('; ') ?: 'None',
                $indicator->is_published ? 'Published' : ($indicator->hasOpenHighIssue() ? 'Unpublished; HIGH HOLD' : 'Unpublished; approval required'),
            ];
        }
        $this->table($headers, $rows);
        $markdown = '# INTERNAL — Level '.$this->option('level').' / '.$this->option('year')." staging review\n\nAll source text is untranslated. No achievement status or rating completion has been inferred.\n\n";
        $markdown .= $this->markdownTable($headers, $rows);
        $domains = [];
        foreach (WorkbookPayload::DOMAINS as $domain) {
            $domains[] = [$domain, $records->where('in_current_source', true)->where('primary_domain', $domain)->count(),
                $db->table('indicator_initiative')->whereIn('indicator_id', $records->pluck('id'))->where('in_current_source', true)->where('domain', $domain)->count(),
                $db->table('initiatives')->where($scope)->where('in_current_source', true)->where('domain', $domain)->count()];
        }
        $markdown .= "\n## Domain reconciliation\n\n".$this->markdownTable(['Domain', 'Primary indicators', 'Source associations', 'Unique-marked initiatives'], $domains);
        $unresolved = $db->table('indicator_initiative')->whereIn('indicator_id', $records->pluck('id'))->where('in_current_source', true)->where('mapping_status', 'unresolved')->get();
        $markdown .= "\n## Unresolved canonical mappings\n\n";
        foreach ($unresolved as $row) {
            $markdown .= '- '.$row->source_id.': '.$row->cross_reference_ms.". Source association retained; no canonical target guessed.\n";
        }
        $markdown .= "\n## Import provenance\n\n";
        $run = $db->table('import_runs')->where('confirmed_level', $this->option('level'))->where('evaluation_year', $this->option('year'))->where('status', 'imported')->orderByDesc('id')->first();
        if ($run) {
            $markdown .= 'Batch '.$run->id.'; workbook SHA-256 `'.$run->source_sha256."`.\n\nSource title: ".$run->source_title."\n\nConfirmation: ".$run->level_confirmation."\n";
        }
        $directory = storage_path('app/private/workbook');
        File::ensureDirectoryExists($directory);
        $path = $directory.'/review-level-'.(int) $this->option('level').'-'.(int) $this->option('year').'.md';
        File::put($path, $markdown);
        $this->info('Private report: '.$path);

        return self::SUCCESS;
    }

    private function markdownTable(array $headers, array $rows): string
    {
        $escape = fn ($value) => str_replace(["\r", "\n", '|'], ['', '<br>', '\\|'], (string) $value);
        $line = fn ($row) => '| '.implode(' | ', array_map($escape, $row))." |\n";

        return $line($headers).$line(array_fill(0, count($headers), '---')).implode('', array_map($line, $rows));
    }
}
