<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->dropColumn('short_description');
        });
    }

    public function down(): void
    {
        // Restores the column only; removed descriptions cannot be recovered.
        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->text('short_description')->nullable();
        });
    }
};
