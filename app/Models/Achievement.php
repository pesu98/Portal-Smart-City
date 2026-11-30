<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title', 'achievement_year', 'category', 'recognition_level', 'achievement_type',
        'awarding_body', 'description', 'icon', 'cover_image', 'image_alt', 'photos', 'is_featured',
    ];

    protected function casts(): array
    {
        return ['achievement_year' => 'integer', 'photos' => 'array', 'is_featured' => 'boolean'];
    }
}
