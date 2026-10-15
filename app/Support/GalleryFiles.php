<?php
namespace App\Support;

use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class GalleryFiles
{
    public static function url(?string $path): string
    {
        if (!$path) return asset('images/gallery-placeholder.svg');
        return asset(str_starts_with($path, 'images/') ? $path : 'storage/'.$path);
    }

    public static function store(UploadedFile $file, string $folder): string
    {
        $path = $file->store('gallery/'.$folder, 'public');
        if (!$path) throw ValidationException::withMessages(['images' => 'The image could not be saved. Please try again.']);
        return $path;
    }

    public static function removeUnused(?string $path): void
    {
        if (!$path || !preg_match('~\Agallery/(?:covers|images)/[a-zA-Z0-9_-]+\.(?:jpg|jpeg|png|webp)\z~i', $path)) return;
        if (GalleryAlbum::where('cover_image', $path)->exists() || GalleryImage::where('image_path', $path)->exists()) return;
        if (!Storage::disk('public')->delete($path)) Log::warning('Could not remove unused gallery image.', ['path' => $path]);
    }
}
