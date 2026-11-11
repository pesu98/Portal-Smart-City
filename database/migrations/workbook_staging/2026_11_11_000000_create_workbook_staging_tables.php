<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Nested directory: normal portal migrations do not discover this migration.
    protected $connection = 'workbook_staging';

    public function up(): void
    {
        $schema = Schema::connection($this->connection);
        $schema->create('rating_levels', function (Blueprint $t) {
            $t->id();
            $t->unsignedTinyInteger('number')->unique();
            $t->string('name_en');
            $t->string('name_ms')->nullable();
        });
        $schema->create('import_runs', function (Blueprint $t) {
            $t->id();
            $t->string('source_file');
            $t->string('source_sha256', 64);
            $t->string('json_sha256', 64);
            $t->unsignedTinyInteger('confirmed_level');
            $t->unsignedSmallInteger('evaluation_year');
            $t->text('source_title');
            $t->text('level_confirmation');
            $t->string('status');
            $t->json('before_snapshot');
            $t->json('after_snapshot');
            $t->json('warnings');
            $t->timestamps();
        });
        $schema->create('indicators', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rating_level_id')->constrained('rating_levels');
            $t->unsignedSmallInteger('evaluation_year');
            $t->unsignedInteger('number');
            $t->text('name_en');
            $t->text('name_ms')->nullable();
            $t->string('primary_domain');
            $t->string('iso_category');
            foreach (['source_department', 'numerator_unit', 'denominator_unit', 'iso_reference', 'meaning'] as $field) {
                $t->text($field.'_ms')->nullable();
                $t->text($field.'_en')->nullable();
            }
            // Decimal strings preserve exact source precision on SQLite and MySQL.
            $t->string('numerator')->nullable();
            $t->string('denominator')->nullable();
            $t->string('calculation_type');
            $t->string('calculated_percent')->nullable();
            $t->string('reported_percent')->nullable();
            $t->string('verification_status');
            $t->boolean('is_published')->default(false);
            $t->boolean('in_current_source')->default(true);
            $t->text('internal_notes_ms')->nullable();
            $t->text('source_check_ms')->nullable();
            $t->json('provenance');
            $t->unique(['rating_level_id', 'evaluation_year', 'number'], 'indicator_identity');
        });
        $schema->create('indicator_domains', function (Blueprint $t) {
            $t->id();
            $t->foreignId('indicator_id')->constrained('indicators');
            $t->string('domain');
            $t->unique(['indicator_id', 'domain']);
        });
        $schema->create('initiatives', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rating_level_id')->constrained('rating_levels');
            $t->unsignedSmallInteger('evaluation_year');
            $t->string('source_id');
            $t->string('domain');
            foreach (['name', 'description', 'agency', 'type', 'scale', 'platform'] as $field) {
                $t->text($field.'_ms')->nullable();
                $t->text($field.'_en')->nullable();
            }
            $t->text('candidate_url')->nullable();
            $t->boolean('url_verified')->default(false);
            $t->boolean('is_published')->default(false);
            $t->boolean('in_current_source')->default(true);
            $t->json('provenance');
            $t->unique(['rating_level_id', 'evaluation_year', 'source_id'], 'initiative_identity');
        });
        $schema->create('indicator_initiative', function (Blueprint $t) {
            $t->id();
            $t->foreignId('indicator_id')->constrained('indicators');
            $t->foreignId('initiative_id')->nullable()->constrained('initiatives');
            $t->string('source_id');
            $t->string('domain');
            $t->string('role');
            $t->boolean('source_unique');
            $t->text('cross_reference_ms')->nullable();
            $t->string('mapping_status');
            $t->boolean('is_published')->default(false);
            $t->boolean('in_current_source')->default(true);
            // Original association text survives canonical deduplication.
            $t->json('source_record');
            $t->unique(['indicator_id', 'source_id']);
        });
        $schema->create('supporting_data', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rating_level_id')->constrained('rating_levels');
            $t->unsignedSmallInteger('evaluation_year');
            $t->string('source_key');
            $t->text('title_ms');
            $t->text('title_en')->nullable();
            $t->json('cells');
            $t->json('internal_notes');
            $t->boolean('is_published')->default(false);
            $t->boolean('in_current_source')->default(true);
            $t->unique(['rating_level_id', 'evaluation_year', 'source_key'], 'support_identity');
        });
        $schema->create('supporting_data_indicator', function (Blueprint $t) {
            $t->id();
            $t->foreignId('supporting_data_id')->constrained('supporting_data');
            $t->foreignId('indicator_id')->constrained('indicators');
            $t->unique(['supporting_data_id', 'indicator_id']);
        });
        $schema->create('data_issues', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rating_level_id')->constrained('rating_levels');
            $t->unsignedSmallInteger('evaluation_year');
            $t->string('source_key');
            $t->string('priority');
            $t->text('title_ms');
            $t->text('details_ms');
            $t->text('suggestion_ms');
            $t->string('status')->default('open');
            $t->text('resolution')->nullable();
            $t->timestamp('resolved_at')->nullable();
            $t->string('resolved_by')->nullable();
            $t->json('provenance');
            $t->unique(['rating_level_id', 'evaluation_year', 'source_key'], 'issue_identity');
        });
        $schema->create('data_issue_indicator', function (Blueprint $t) {
            $t->id();
            $t->foreignId('data_issue_id')->constrained('data_issues');
            $t->foreignId('indicator_id')->constrained('indicators');
            $t->unique(['data_issue_id', 'indicator_id']);
        });
    }

    public function down(): void
    {
        foreach (['data_issue_indicator', 'data_issues', 'supporting_data_indicator', 'supporting_data', 'indicator_initiative', 'initiatives', 'indicator_domains', 'indicators', 'import_runs', 'rating_levels'] as $table) {
            Schema::connection($this->connection)->dropIfExists($table);
        }
    }
};
