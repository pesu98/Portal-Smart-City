<?php
namespace App\Http\Controllers;

use App\Models\GalleryAlbum;

class PublicGalleryController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::with(['images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])
            ->orderBy('sort_order')->orderByDesc('album_date')->orderByDesc('id')->get()->map(fn ($album) => [
                'id' => $album->id, 'title' => $album->title, 'description' => $album->short_description,
                'date' => $album->album_date->toDateString(), 'location' => null, 'cover' => $album->cover_url,
                'photos' => $album->images->map(fn ($image) => [$image->image_url, $image->caption ?? $album->title])->all(),
            ])->all();
        return view('pages.gallery', compact('albums'));
    }
}
