<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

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
            'source' => ['nullable', 'string', 'max:100'],
            'news_date' => ['required', 'date_format:Y-m-d'],
            'image' => [$this->isMethod('POST') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'url' => ['nullable', 'string', 'url:http,https', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'News title is required.',
            'source.max' => 'News source must not exceed 100 characters.',
            'title.max' => 'News title must not exceed 120 characters.',
            'news_date.required' => 'News date is required.',
            'news_date.date_format' => 'Please enter a valid news date.',
            'image.required' => 'Please select a news image.',
            'image.image' => 'Please upload a valid image.',
            'image.mimes' => 'Use a JPG, PNG or WebP image.',
            'image.max' => 'The image must not exceed 10 MB.',
            'url.url' => 'Please enter a valid URL starting with https:// or http://.',
        ];
    }
}
