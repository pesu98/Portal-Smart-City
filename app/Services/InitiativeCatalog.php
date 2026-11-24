<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class InitiativeCatalog
{
    public function all(): Collection
    {
        $path = config('initiative_catalog.data_file');
        abort_unless(is_file($path), 500, 'The SCIP initiative catalogue has not been imported.');

        return collect(Cache::remember('scip.initiatives.'.filemtime($path), 60, fn () => json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR)['initiatives']));
    }

    public function categories(): Collection
    {
        $path = config('initiative_catalog.data_file');
        abort_unless(is_file($path), 500, 'The SCIP initiative catalogue has not been imported.');

        return collect(Cache::remember('scip.categories.'.filemtime($path), 60, fn () => json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR)['categories']));
    }

    public function summary(): array
    {
        $records = $this->all();
        $statusCounts = $records->countBy('status');
        return [
            'total' => $records->count(),
            'completed' => $statusCounts->get('Telah dilaksanakan', 0),
            'ongoing' => $statusCounts->get('Sedang dilaksanakan', 0),
            'not_started' => $statusCounts->get('Belum dilaksanakan', 0),
            'completion_rate' => $records->isEmpty() ? 0 : round($statusCounts->get('Telah dilaksanakan', 0) / $records->count() * 100, 1),
            'by_category' => $records->countBy('kategori_kod')->all(),
        ];
    }

    public function findDetail(string $slug): ?array
    {
        return $this->all()->first(fn (array $initiative) => $initiative['slug'] === $slug && $initiative['paparan'] === 'butiran_penuh');
    }
}
