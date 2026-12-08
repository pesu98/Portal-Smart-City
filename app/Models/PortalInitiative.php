<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalInitiative extends Model
{
    protected $fillable = [
        'slug', 'name', 'category_code', 'theme', 'phase', 'status', 'publication_status', 'completion_year',
        'lead_department', 'summary', 'overview', 'public_url', 'link_access',
        'related_indicators', 'features', 'objectives', 'statistics', 'image_path',
        'image_caption', 'header_image_path', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'objectives' => 'array',
            'statistics' => 'array',
            'completion_year' => 'integer',
        ];
    }

    public function categoryLabel(): string
    {
        return [
            'SG' => 'Smart Governance',
            'SE' => 'Smart Economy',
            'SP' => 'Smart People',
            'SL' => 'Smart Living',
            'SM' => 'Smart Mobility',
            'SEnv' => 'Smart Environment',
            'SD' => 'Smart Infrastructure',
        ][$this->category_code] ?? $this->category_code;
    }
}
