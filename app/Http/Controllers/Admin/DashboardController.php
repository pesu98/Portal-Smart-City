<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\News;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalNews = News::count();
        // The public News page displays every saved record; there is no draft status.
        $publishedNews = $totalNews;
        $totalGalleryAlbums = GalleryAlbum::count();
        $totalGalleryImages = GalleryImage::count();
        $recentNews = News::orderByDesc('news_date')->orderByDesc('id')->limit(5)->get();
        $recentAlbums = GalleryAlbum::with('images:id,gallery_album_id,image_path,caption,sort_order')
            ->withCount('images')
            ->orderByDesc('created_at')->orderByDesc('id')->limit(4)->get();

        $domainColors = [
            'governance' => '#2d3c71',
            'economy' => '#0f7549',
            'living' => '#a76815',
            'people' => '#4e3c98',
            'mobility' => '#a0344e',
            'environment' => '#4f6c1b',
            'infrastructure' => '#056c6f',
            'general' => '#0879be',
        ];
        $domainCounts = News::query()
            ->selectRaw("LOWER(COALESCE(NULLIF(domain, ''), 'general')) as domain_key, COUNT(*) as total")
            ->groupBy('domain_key')
            ->pluck('total', 'domain_key');
        $newsByDomain = collect(News::DOMAINS)->map(fn (string $label, string $key) => [
            'key' => $key,
            'label' => $label,
            'count' => (int) $domainCounts->get($key, 0),
            'color' => $domainColors[$key],
        ])->values();

        $newsByDomain->push([
            'key' => 'general',
            'label' => 'General',
            'count' => (int) $domainCounts->get('general', 0),
            'color' => $domainColors['general'],
        ]);

        $periodStart = now()->startOfMonth()->subMonths(5);
        $periodEnd = now()->endOfMonth();
        $months = collect(range(0, 5))->map(fn (int $offset) => $periodStart->copy()->addMonths($offset));
        $startDate = $periodStart->toDateString();
        $endDate = $periodEnd->toDateString();
        $startTimestamp = $periodStart->toDateTimeString();
        $endTimestamp = $periodEnd->endOfDay()->toDateTimeString();

        $newsActivity = News::query()
            ->whereBetween('news_date', [$startDate, $endDate])
            ->selectRaw("DATE_FORMAT(news_date, '%Y-%m') as month_key, COUNT(*) as total")
            ->groupBy('month_key')->pluck('total', 'month_key');
        $albumActivity = DB::table('gallery_albums')
            ->whereBetween('created_at', [$startTimestamp, $endTimestamp])
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month_key, COUNT(*) as total")
            ->groupBy('month_key')->pluck('total', 'month_key');
        $activity = [
            'labels' => $months->map(fn ($month) => $month->format('M Y'))->all(),
            'news' => $months->map(fn ($month) => (int) $newsActivity->get($month->format('Y-m'), 0))->all(),
            'albums' => $months->map(fn ($month) => (int) $albumActivity->get($month->format('Y-m'), 0))->all(),
        ];

        return view('admin.dashboard', compact(
            'totalNews', 'publishedNews', 'totalGalleryAlbums', 'totalGalleryImages',
            'recentNews', 'recentAlbums', 'newsByDomain', 'activity'
        ));
    }
}
