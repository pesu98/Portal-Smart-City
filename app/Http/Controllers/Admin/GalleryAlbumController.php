<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryAlbumRequest;
use App\Models\GalleryAlbum;
use App\Models\PortalPageSetting;
use App\Support\GalleryFiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class GalleryAlbumController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'between:1000,9999'],
            'upload' => ['sometimes', 'boolean'],
        ]);
        $query = GalleryAlbum::withCount('images')->with(['images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')]);
        if ($filters['search'] ?? null) $query->where('title', 'like', '%'.addcslashes($filters['search'], '%_\\').'%');
        if ($filters['year'] ?? null) $query->whereYear('album_date', $filters['year']);
        $albums = $query->orderByDesc('album_date')->paginate(6)->appends($filters);
        $years = GalleryAlbum::pluck('album_date')->map(fn ($date) => $date->format('Y'))->unique()->sortDesc()->values();
        return view('admin.gallery.index', [
            'albums' => $albums,
            'years' => $years,
            'filters' => $filters,
            'headerImageUrl' => PortalPageSetting::headerImageUrl('gallery'),
        ]);
    }

    public function create() { return view('admin.gallery.form', ['album' => new GalleryAlbum, 'addingAlbum' => true]); }
    public function edit(Request $request, GalleryAlbum $album) { return view('admin.gallery.form', ['album' => $album, 'addingAlbum' => $request->query('flow') === 'add']); }

    public function store(GalleryAlbumRequest $request)
    {
        $path = $request->hasFile('cover_image') ? GalleryFiles::store($request->file('cover_image'), 'covers') : null;
        try {
            $album = DB::transaction(fn () => GalleryAlbum::create([...$request->safe()->only(['title', 'album_date']), 'cover_image' => $path]));
        } catch (Throwable $e) { GalleryFiles::removeUnused($path); throw $e; }
        return $this->saved($request, $album, 'Album created successfully.');
    }

    public function update(GalleryAlbumRequest $request, GalleryAlbum $album)
    {
        $path = $request->hasFile('cover_image') ? GalleryFiles::store($request->file('cover_image'), 'covers') : null;
        try {
            $old = DB::transaction(function () use ($album, $request, $path) {
                $record = GalleryAlbum::lockForUpdate()->findOrFail($album->id);
                $old = $record->cover_image;
                $record->fill($request->safe()->only(['title', 'album_date']));
                if ($path || $request->boolean('remove_cover')) $record->cover_image = $path;
                $record->save();
                return $old;
            });
        } catch (Throwable $e) { GalleryFiles::removeUnused($path); throw $e; }
        if ($path || $request->boolean('remove_cover')) GalleryFiles::removeUnused($old);
        return $this->saved($request, $album, 'Album updated successfully.');
    }

    public function destroy(GalleryAlbum $album)
    {
        $paths = DB::transaction(function () use ($album) {
            $record = GalleryAlbum::lockForUpdate()->findOrFail($album->id);
            $paths = $record->images()->pluck('image_path')->push($record->cover_image);
            $record->delete();
            return $paths;
        });
        foreach ($paths as $path) GalleryFiles::removeUnused($path);
        return redirect()->route('admin.gallery.index')->with('success', 'Album and its images deleted.');
    }

    private function saved(Request $request, GalleryAlbum $album, string $message)
    {
        return ($request->input('next') === 'images' ? redirect()->route('admin.gallery.images.index', ['album' => $album, ...($request->query('flow') === 'add' ? ['flow' => 'add'] : [])]) : redirect()->route('admin.gallery.index'))->with('success', $message);
    }
}
