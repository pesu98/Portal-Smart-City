<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portal_initiatives', function (Blueprint $table) {
            $table->string('publication_status', 20)->default('published')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('portal_initiatives', function (Blueprint $table) {
            $table->dropColumn('publication_status');
        });
    }
};
