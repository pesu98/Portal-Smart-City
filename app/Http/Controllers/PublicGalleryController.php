<?php
namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use App\Models\PortalPageSetting;

class PublicGalleryController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::where('status', 'published')->with(['images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])
            ->orderByDesc('album_date')->get()->map(fn ($album) => [
                'id' => $album->id, 'title' => $album->title,
                'date' => $album->album_date->toDateString(), 'location' => null, 'cover' => $album->cover_url,
                'photos' => $album->images->map(fn ($image) => [$image->image_url, $image->caption ?? $album->title])->all(),
            ])->all();
        return view('pages.gallery', [
            'albums' => $albums,
            'pageHeaderImageUrl' => PortalPageSetting::headerImageUrl('gallery'),
        ]);
    }
}
