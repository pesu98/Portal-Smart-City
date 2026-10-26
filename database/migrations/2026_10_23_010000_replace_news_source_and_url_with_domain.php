<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            // Leave existing articles untagged until an administrator classifies them.
            $table->string('domain', 32)->nullable();
            $table->dropColumn(['source', 'url']);
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('source', 100)->nullable();
            $table->string('url')->nullable();
            $table->dropColumn('domain');
        });
    }
};
