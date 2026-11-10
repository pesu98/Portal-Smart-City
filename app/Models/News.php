<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class News extends Model
{
    public const DOMAINS = [
        'governance' => 'Smart Governance',
        'economy' => 'Smart Economy',
        'living' => 'Smart Living',
        'people' => 'Smart People',
        'mobility' => 'Smart Mobility',
        'environment' => 'Smart Environment',
        'infrastructure' => 'Smart Infrastructure',
    ];

    public function getImageUrlAttribute(): string
    {
        // Existing portal assets can still be referenced without copying or deleting them.
        return str_starts_with($this->image, 'images/')
            ? asset($this->image)
            : Storage::disk('public')->url($this->image);
    }

    public function getDomainLabelAttribute(): ?string
    {
        return self::DOMAINS[$this->domain] ?? null;
    }

    public function getContentBlocksAttribute(): array
    {
        $blocks = [];
        $paragraph = [];
        $flush = function () use (&$blocks, &$paragraph) {
            if ($paragraph !== []) $blocks[] = ['type' => 'paragraph', 'text' => implode("\n", $paragraph)];
            $paragraph = [];
        };
        foreach (preg_split('/\R/u', trim($this->content ?? '')) as $line) {
            if (preg_match('/^#{2,3}\s+(.+)$/u', trim($line), $heading)) {
                $flush();
                $blocks[] = ['type' => 'heading', 'text' => $heading[1]];
            } elseif (trim($line) === '') {
                $flush();
            } else {
                $paragraph[] = $line;
            }
        }
        $flush();
        return $blocks;
    }

    public function getReadingMinutesAttribute(): int
    {
        $words = preg_split('/\s+/u', trim(($this->short_description ?? '').' '.($this->content ?? '')), -1, PREG_SPLIT_NO_EMPTY);
        return max(1, (int) ceil(count($words) / 200));
    }

    protected $table = 'news';

    protected $attributes = ['news_type' => 'internal'];

    public function getIsExternalAttribute(): bool
    {
        return $this->news_type === 'external';
    }

    public function getHasExternalLinkAttribute(): bool
    {
        return $this->is_external && is_string($this->external_url)
            && \Illuminate\Support\Str::isUrl($this->external_url, ['http', 'https']);
    }

    public function getArticleUrlAttribute(): string
    {
        return $this->has_external_link ? $this->external_url : route('news.show', $this);
    }

    protected $fillable = [
        'title',
        'news_type',
        'source_name',
        'external_url',
        'short_description',
        'content',
        'domain',
        'news_date',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'news_date' => 'date',
        ];
    }
}
