<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->unsignedSmallInteger('achievement_year');
            $table->string('category', 80);
            $table->string('recognition_level', 32);
            $table->string('achievement_type', 32);
            $table->string('awarding_body', 180)->nullable();
            $table->text('description');
            $table->string('icon', 32)->default('trophy');
            $table->string('cover_image')->nullable();
            $table->string('image_alt', 180)->nullable();
            $table->json('photos')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->index(['achievement_year', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
