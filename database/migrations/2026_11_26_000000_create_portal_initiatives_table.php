<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_initiatives', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category_code', 8);
            $table->string('theme')->nullable();
            $table->string('phase', 40)->nullable();
            $table->string('status', 40);
            $table->unsignedSmallInteger('completion_year')->nullable();
            $table->string('lead_department')->nullable();
            $table->text('summary');
            $table->longText('overview');
            $table->string('public_url', 2048)->nullable();
            $table->string('link_access', 20)->default('Tiada pautan');
            $table->text('related_indicators')->nullable();
            $table->json('features')->nullable();
            $table->json('objectives')->nullable();
            $table->json('statistics')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_initiatives');
    }
};
