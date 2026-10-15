<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GalleryAlbumRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:80'],
            'short_description' => ['nullable', 'string', 'max:160'],
            'album_date' => ['required', 'date_format:Y-m-d'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'remove_cover' => ['sometimes', 'boolean'],
            'next' => ['sometimes', 'in:albums,images'],
        ];
    }
    public function messages(): array
    {
        return ['cover_image.max' => 'The cover image must not exceed 10 MB.',
            'cover_image.mimes' => 'Use a JPG, PNG or WebP cover image.'];
    }
}
