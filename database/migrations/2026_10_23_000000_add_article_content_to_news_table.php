<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->text('short_description')->nullable();
            // Existing external-link articles have no local body yet.
            $table->longText('content')->nullable();
            $table->string('url')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('news')->whereNull('url')->update(['url' => '']);
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['short_description', 'content']);
            $table->string('url')->nullable(false)->change();
        });
    }
};
