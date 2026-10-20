<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->string('status', 20)->default('draft');
        });
        // Albums visible before this change must remain published.
        DB::table('gallery_albums')->update(['status' => 'published']);
    }

    public function down(): void
    {
        Schema::table('gallery_albums', fn (Blueprint $table) => $table->dropColumn('status'));
    }
};
