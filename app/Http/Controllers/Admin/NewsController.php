<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use App\Models\PortalPageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:120'], 'sort' => ['nullable', 'in:newest,oldest']]);
        $search = $filters['search'] ?? '';
        $sort = $filters['sort'] ?? 'newest';
        $news = News::query()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->orderBy('news_date', $sort === 'oldest' ? 'asc' : 'desc')
            ->orderBy('id', $sort === 'oldest' ? 'asc' : 'desc')
            ->paginate(10)->withQueryString();

        return view('admin.news.index', [
            'news' => $news,
            'search' => $search,
            'sort' => $sort,
            'headerImageUrl' => PortalPageSetting::headerImageUrl('news'),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.form', ['news' => new News]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $path = $this->storeImage($request);
        try {
            DB::transaction(fn () => News::create([...$request->safe()->except('image'), 'image' => $path]));
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($path);
            throw $exception;
        }

        return redirect()->route('admin.news.index')->with('success', 'News created successfully. It is now available on the public News page.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', compact('news'));
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $path = $request->hasFile('image') ? $this->storeImage($request) : null;
        try {
            $oldImage = DB::transaction(function () use ($news, $request, $path) {
                $record = News::lockForUpdate()->findOrFail($news->id);
                $old = $record->image;
                $record->fill($request->safe()->except('image'));
                if ($path !== null) $record->image = $path;
                $record->save();
                return $old;
            });
        } catch (Throwable $exception) {
            if ($path !== null) Storage::disk('public')->delete($path);
            throw $exception;
        }
        if ($path !== null) $this->removeUnusedImage($oldImage);

        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }

    public function preview(NewsRequest $request, ?News $news = null): \Illuminate\Http\Response
    {
        // Render unsaved input using the public article template without writing files or records.
        $article = new News($request->safe()->except('image'));
        $previewImage = $news?->image_url;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $previewImage = 'data:'.$file->getMimeType().';base64,'.base64_encode($file->get());
        }

        return response()->view('pages.news-show', [
            'news' => $article, 'isPreview' => true, 'previewImage' => $previewImage,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function destroy(News $news): RedirectResponse
    {
        $path = DB::transaction(function () use ($news) {
            $record = News::lockForUpdate()->findOrFail($news->id);
            $path = $record->image;
            $record->delete();
            return $path;
        });
        $this->removeUnusedImage($path);

        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully.');
    }

    private function storeImage(NewsRequest $request): string
    {
        $path = $request->file('image')->store('news', 'public');
        if (!$path) throw ValidationException::withMessages(['image' => 'The image could not be saved. Please try again.']);
        return $path;
    }

    private function removeUnusedImage(string $path): void
    {
        // Delete only files managed by this module, never portal assets or shared images.
        if (!preg_match('~\Anews/[a-zA-Z0-9_-]+\.(?:jpg|jpeg|png|webp)\z~i', $path) || News::where('image', $path)->exists()) return;
        if (!Storage::disk('public')->delete($path)) Log::warning('Could not remove unused news image.', ['path' => $path]);
    }
}
