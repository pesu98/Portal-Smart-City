<?php

namespace App\Http\Requests\Admin;

use App\Models\News;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'domain' => ['required', 'string', Rule::in(array_keys(News::DOMAINS))],
            'news_date' => ['required', 'date_format:Y-m-d'],
            'image' => [$this->routeIs('admin.news.store') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'short_description' => ['nullable', 'string', 'max:2000'],
            'content' => ['required', 'string', 'max:200000'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'News title is required.',
            'domain.required' => 'Please choose a Smart City domain.',
            'domain.in' => 'Please choose one of the seven Smart City domains.',
            'title.max' => 'News title must not exceed 120 characters.',
            'news_date.required' => 'News date is required.',
            'news_date.date_format' => 'Please enter a valid news date.',
            'image.required' => 'Please select a news image.',
            'image.image' => 'Please upload a valid image.',
            'image.mimes' => 'Use a JPG, PNG or WebP image.',
            'image.max' => 'The image must not exceed 10 MB.',
            'content.required' => 'Please enter the full news content.',
        ];
    }
}
