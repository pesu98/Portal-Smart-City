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
            'news_type' => ['required', Rule::in(['internal', 'external'])],
            'source_name' => ['required_if:news_type,external', 'nullable', 'string', 'max:100'],
            'external_url' => ['required_if:news_type,external', 'nullable', 'url:http,https', 'max:2048'],
            'title' => ['required', 'string', 'max:120'],
            'domain' => ['required', 'string', Rule::in(array_keys(News::DOMAINS))],
            'news_date' => ['required', 'date_format:Y-m-d'],
            'image' => [$this->routeIs('admin.news.store') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'short_description' => ['nullable', 'string', 'max:2000'],
            'content' => ['required_if:news_type,internal', 'nullable', 'string', 'max:200000'],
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
            'content.required_if' => 'Please enter the full news content for portal news.',
            'source_name.required_if' => 'Please enter the external publisher or source name.',
            'external_url.required_if' => 'Please enter the original article URL.',
            'external_url.url' => 'Please enter a valid http:// or https:// article URL.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (!$this->has('news_type')) $this->merge(['news_type' => 'internal']);
        if ($this->input('news_type') === 'internal') {
            $this->merge(['source_name' => null, 'external_url' => null]);
        }
    }
}
