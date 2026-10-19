<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\News;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalNews = News::count();
        // The public News page displays every saved record; there is no draft status.
        $publishedNews = $totalNews;
        $totalGalleryImages = GalleryImage::count();
        $recentNews = News::orderByDesc('news_date')->orderByDesc('id')->limit(5)->get();
        $recentImages = GalleryImage::with('album:id,title')
            ->orderByDesc('created_at')->orderByDesc('id')->limit(6)->get();

        return view('admin.dashboard', compact(
            'totalNews', 'publishedNews', 'totalGalleryImages', 'recentNews', 'recentImages'
        ));
    }
}
