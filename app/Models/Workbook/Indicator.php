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
        return ['is_published' => 'boolean', 'in_current_source' => 'boolean'];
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
            && ! DB::connection($this->getConnectionName())->table('indicator_initiative')->where('indicator_id', $this->id)->where('in_current_source', true)->where('mapping_status', 'unresolved')->exists();
    }

    public function scopePublished($query)
    {
        // Query-time gate also prevents accidentally exposing a High issue after publication.
        return $query->where('is_published', true)->where('in_current_source', true)->where('verification_status', '!=', 'data_pending')
            ->whereNotExists(function ($sub) {
                $sub->selectRaw('1')->from('data_issue_indicator')
                    ->join('data_issues', 'data_issues.id', '=', 'data_issue_indicator.data_issue_id')
                    ->whereColumn('indicator_id', 'indicators.id')->where('priority', 'high')->where('status', 'open');
            })->whereNotExists(function ($sub) {
                $sub->selectRaw('1')->from('indicator_initiative')->whereColumn('indicator_id', 'indicators.id')
                    ->where('in_current_source', true)->where('mapping_status', 'unresolved');
            });
    }
}
