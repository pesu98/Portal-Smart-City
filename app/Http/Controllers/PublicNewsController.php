<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class PublicNewsController extends Controller
{
    public function index(): View
    {
        $allNews = News::orderByDesc('news_date')->orderByDesc('id')->get()->map(fn (News $news) => [
            $news->title, '', $news->news_date->toDateString(), $news->news_date->format('j M Y'),
            'News', $news->image_url, $news->title, $news->external_url, $news->source,
        ])->all();

        return view('pages.news', compact('allNews'));
    }
}
