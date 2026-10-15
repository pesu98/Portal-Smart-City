<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GalleryAlbum extends Model
{
    public function getCoverUrlAttribute(): string
    {
        $first = $this->relationLoaded('images') ? $this->images->sortBy(fn ($image) => [$image->sort_order, $image->id])->first() : $this->images()->orderBy('sort_order')->orderBy('id')->first();
        return \App\Support\GalleryFiles::url($this->cover_image ?: $first?->image_path);
    }

    protected $fillable = [
        'title',
        'short_description',
        'album_date',
        'cover_image',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'album_date' => 'date',
            'sort_order' => 'integer',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(GalleryImage::class);
    }
}
