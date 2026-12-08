<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PortalPageSetting extends Model
{
    protected $fillable = [
        'page_key',
        'header_image_path',
    ];

    public static function headerImageUrl(string $pageKey): ?string
    {
        $path = static::query()->where('page_key', $pageKey)->value('header_image_path');

        return filled($path) ? Storage::disk('public')->url($path) : null;
    }
}
