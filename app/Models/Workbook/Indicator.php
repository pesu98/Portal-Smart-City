<?php

namespace App\Models\Workbook;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use LogicException;

class Indicator extends Model
{
    protected $connection = 'workbook_staging';

    public $timestamps = false;

    protected $guarded = ['id'];

    // Explicit allowlist: source notes, issue details and provenance are private.
    protected $visible = ['id', 'number', 'evaluation_year', 'name_en', 'name_ms', 'primary_domain', 'iso_category', 'meaning_ms', 'meaning_en', 'source_department_ms', 'source_department_en', 'iso_reference_ms', 'iso_reference_en', 'numerator', 'numerator_unit_ms', 'numerator_unit_en', 'denominator', 'denominator_unit_ms', 'denominator_unit_en', 'calculation_type', 'calculated_percent', 'reported_percent', 'verification_status'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'in_current_source' => 'boolean', 'is_percentage' => 'boolean'];
    }

    public function measurementValue(): ?string
    {
        return $this->calculated_value ?? $this->calculated_percent;
    }

    public function measurementIsPercentage(): bool
    {
        return $this->is_percentage ?? true;
    }

    public function measurementLabel(bool $reported = false): ?string
    {
        $value = $reported ? ($this->reported_value ?? $this->reported_percent) : $this->measurementValue();
        if ($value === null) { return null; }
        return $value.($this->measurementIsPercentage() ? '%' : ' '.$this->result_unit_ms);
    }

    protected static function booted(): void
    {
        static::saving(function (self $indicator) {
            if ($indicator->is_published && ! $indicator->canPublish()) {
                throw new LogicException('Indicator cannot be published: missing data, unresolved mapping or open High-priority issue.');
            }
        });
    }

    public function hasOpenHighIssue(): bool
    {
        return DB::connection($this->getConnectionName())->table('data_issue_indicator')
            ->join('data_issues', 'data_issues.id', '=', 'data_issue_indicator.data_issue_id')
            ->where('indicator_id', $this->id)->where('priority', 'high')->where('status', 'open')->exists();
    }

    public function canPublish(): bool
    {
        return $this->exists && $this->in_current_source && $this->verification_status !== 'data_pending'
            && ! $this->hasOpenHighIssue()
            && static::query()->whereKey($this->id)->withoutBlockingAssociations()->exists();
    }

    public function scopeWithoutBlockingAssociations($query)
    {
        return $query->whereNotExists(function ($sub) {
            $sub->selectRaw('1')->from('indicator_initiative')->whereColumn('indicator_id', 'indicators.id')
                ->where('in_current_source', true)->where('mapping_status', 'unresolved');
            foreach (config('workbook.withheld_association_exceptions', []) as $exception) {
                $sub->whereNot(function ($allowed) use ($exception) {
                    $allowed->where('source_id', $exception['source_id'])
                        ->where('indicators.number', $exception['number'])
                        ->where('indicators.evaluation_year', $exception['year'])
                        ->whereIn('indicators.rating_level_id', function ($levels) use ($exception) {
                            $levels->select('id')->from('rating_levels')->where('number', $exception['level']);
                        });
                });
            }
        });
    }

    public function scopePublished($query)
    {
        // Query-time gate also prevents accidentally exposing a High issue after publication.
        return $query->where('is_published', true)->where('in_current_source', true)->where('verification_status', '!=', 'data_pending')
            ->whereNotExists(function ($sub) {
                $sub->selectRaw('1')->from('data_issue_indicator')
                    ->join('data_issues', 'data_issues.id', '=', 'data_issue_indicator.data_issue_id')
                    ->whereColumn('indicator_id', 'indicators.id')->where('priority', 'high')->where('status', 'open');
            })->withoutBlockingAssociations();
    }
}
