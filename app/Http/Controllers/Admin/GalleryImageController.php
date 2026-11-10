<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Support\GalleryFiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class GalleryImageController extends Controller
{
    public function index(Request $request, GalleryAlbum $album)
    {
        $images = $album->images()->orderBy('sort_order')->orderBy('id')->get();
        return view('admin.gallery.images', ['album' => $album, 'images' => $images,
            'imageLimit' => GalleryAlbum::MAX_IMAGES, 'remainingSlots' => max(0, GalleryAlbum::MAX_IMAGES - $images->count()),
            'addingAlbum' => $request->query('flow') === 'add']);
    }

    public function store(Request $request, GalleryAlbum $album)
    {
        $request->validate(['images' => ['required', 'array', 'min:1', 'max:'.GalleryAlbum::MAX_IMAGES], 'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240']],
            ['images.*.max' => 'Each image must not exceed 10 MB.', 'images.max' => 'Each album can contain up to '.GalleryAlbum::MAX_IMAGES.' images.']);
        if (collect($request->file('images'))->sum(fn ($file) => $file->getSize()) > 30 * 1024 * 1024)
            throw ValidationException::withMessages(['images' => 'Upload up to 30 MB in one batch. Split larger uploads into separate batches.']);
        $paths = [];
        try {
            DB::transaction(function () use ($album, $request, &$paths) {
                $record = GalleryAlbum::lockForUpdate()->findOrFail($album->id);
                $remaining = max(0, GalleryAlbum::MAX_IMAGES - $record->images()->count());
                if (count($request->file('images')) > $remaining) {
                    throw ValidationException::withMessages(['images' => 'Each album can contain up to '.GalleryAlbum::MAX_IMAGES.' images. '.
                        ($remaining ? 'You can add '.$remaining.' more image(s).' : 'Delete an existing image before uploading another.')]);
                }
                $order = (int) $record->images()->max('sort_order');
                foreach ($request->file('images') as $file) {
                    $paths[] = $path = GalleryFiles::store($file, 'images');
                    $record->images()->create(['image_path' => $path, 'sort_order' => ++$order]);
                }
            });
        } catch (Throwable $e) { foreach ($paths as $path) GalleryFiles::removeUnused($path); throw $e; }
        return redirect()->route('admin.gallery.images.index', ['album' => $album, ...($request->query('flow') === 'add' ? ['flow' => 'add'] : [])])->with('success', count($paths).' images uploaded.');
    }

    public function update(Request $request, GalleryAlbum $album)
    {
        $data = $request->validate([
            'images' => ['required_without:status', 'array', 'min:1'],
            'status' => ['sometimes', 'required', 'in:draft,published'],
            'images.*.id' => ['required', 'integer', 'distinct', Rule::exists('gallery_images', 'id')->where('gallery_album_id', $album->id)],
            'images.*.caption' => ['nullable', 'string', 'max:1000'],
            'images.*.sort_order' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ]);
        DB::transaction(function () use ($album, $data) {
            $record = GalleryAlbum::lockForUpdate()->findOrFail($album->id);
            if (isset($data['status'])) $record->update(['status' => $data['status']]);
            foreach ($data['images'] ?? [] as $image) {
                $album->images()->findOrFail($image['id'])->update(['caption' => $image['caption'] ?? null, 'sort_order' => $image['sort_order']]);
            }
        });
        if ($request->boolean('finish') && isset($data['status'])) {
            return redirect()->route('admin.gallery.index')->with('success', $data['status'] === 'published' ? 'Album published successfully.' : 'Album saved as a draft.');
        }
        return redirect()->route('admin.gallery.images.index', ['album' => $album, ...($request->query('flow') === 'add' ? ['flow' => 'add'] : [])])->with('success', 'Captions and image order saved.');
    }

    public function destroy(Request $request, GalleryAlbum $album)
    {
        $data = $request->validate(['selected' => ['required', 'array', 'min:1'],
            'selected.*' => ['required', 'integer', 'distinct', Rule::exists('gallery_images', 'id')->where('gallery_album_id', $album->id)]]);
        $paths = DB::transaction(function () use ($album, $data) {
            GalleryAlbum::lockForUpdate()->findOrFail($album->id);
            $images = $album->images()->whereIn('id', $data['selected'])->get();
            $album->images()->whereIn('id', $data['selected'])->delete();
            return $images->pluck('image_path');
        });
        foreach ($paths as $path) GalleryFiles::removeUnused($path);
        return redirect()->route('admin.gallery.images.index', ['album' => $album, ...($request->query('flow') === 'add' ? ['flow' => 'add'] : [])])->with('success', count($paths).' images deleted.');
    }
}
