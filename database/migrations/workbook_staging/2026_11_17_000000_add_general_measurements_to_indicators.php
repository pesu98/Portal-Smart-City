<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'workbook_staging';

    public function up(): void
    {
        Schema::connection($this->connection)->table('indicators', function (Blueprint $table) {
            foreach (['calculated_value', 'reported_value', 'result_unit_ms', 'result_multiplier', 'result_tolerance'] as $field) {
                $table->string($field)->nullable();
            }
            $table->boolean('is_percentage')->nullable();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->table('indicators', fn (Blueprint $table) => $table->dropColumn([
            'calculated_value', 'reported_value', 'result_unit_ms', 'result_multiplier', 'result_tolerance', 'is_percentage',
        ]));
    }
};
