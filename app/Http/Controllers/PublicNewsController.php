<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\PortalPageSetting;
use Illuminate\View\View;

class PublicNewsController extends Controller
{
    public function index(): View
    {
        $allNews = News::orderByDesc('news_date')->orderByDesc('id')->get()->map(fn (News $news) => [
            $news->title, $news->short_description, $news->news_date->toDateString(), $news->news_date->format('j M Y'),
            'News', $news->image_url, $news->title, $news->article_url, $news->domain,
            $news->is_external ? $news->source_name : null,
        ])->all();

        return view('pages.news', [
            'allNews' => $allNews,
            'pageHeaderImageUrl' => PortalPageSetting::headerImageUrl('news'),
        ]);
    }

    public function show(News $news): View|\Illuminate\Http\RedirectResponse
    {
        if ($news->has_external_link) return redirect()->away($news->external_url);

        $relatedNews = News::where('id', '!=', $news->id)
            ->when($news->domain, fn ($query) => $query->orderByRaw('CASE WHEN domain = ? THEN 0 ELSE 1 END', [$news->domain]))
            ->orderByDesc('news_date')->orderByDesc('id')->limit(3)->get();
        // Date plus ID gives consistent neighbours even when articles share a date.
        $previousNews = News::where(function ($query) use ($news) {
            $query->whereDate('news_date', '<', $news->news_date->toDateString())
                ->orWhere(fn ($sameDay) => $sameDay->whereDate('news_date', $news->news_date)->where('id', '<', $news->id));
        })->orderByDesc('news_date')->orderByDesc('id')->first();
        $nextNews = News::where(function ($query) use ($news) {
            $query->whereDate('news_date', '>', $news->news_date->toDateString())
                ->orWhere(fn ($sameDay) => $sameDay->whereDate('news_date', $news->news_date)->where('id', '>', $news->id));
        })->orderBy('news_date')->orderBy('id')->first();

        return view('pages.news-show', compact('news', 'relatedNews', 'previousNews', 'nextNews'));
    }
}
