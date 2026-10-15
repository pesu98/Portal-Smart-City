<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class News extends Model
{
    public function getImageUrlAttribute(): string
    {
        // Existing portal assets can still be referenced without copying or deleting them.
        return str_starts_with($this->image, 'images/')
            ? asset($this->image)
            : Storage::disk('public')->url($this->image);
    }

    public function getExternalUrlAttribute(): ?string
    {
        $url = $this->url;
        return is_string($url) && filter_var($url, FILTER_VALIDATE_URL)
            && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true)
            ? $url : null;
    }

    protected $table = 'news';

    protected $fillable = [
        'title',
        'source',
        'news_date',
        'image',
        'url',
    ];

    protected function casts(): array
    {
        return [
            'news_date' => 'date',
        ];
    }
}
