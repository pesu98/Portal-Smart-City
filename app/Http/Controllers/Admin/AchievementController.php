<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\PortalPageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AchievementController extends Controller
{
    private const CATEGORIES = ['Smart City', 'Digital Transformation', 'Sustainability', 'Innovation', 'Mobility', 'Environment', 'Governance', 'Community'];
    private const LEVELS = ['International', 'National', 'State', 'Local'];
    private const TYPES = ['Award', 'Recognition', 'Milestone', 'Collaboration'];
    private const ICONS = ['trophy', 'medal', 'certificate', 'star', 'flag'];

    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:120'], 'sort' => ['nullable', Rule::in(['newest', 'oldest'])]]);
        $search = $filters['search'] ?? '';
        $sort = $filters['sort'] ?? 'newest';
        $achievements = Achievement::query()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->orderBy('achievement_year', $sort === 'oldest' ? 'asc' : 'desc')->orderBy('id', $sort === 'oldest' ? 'asc' : 'desc')
            ->paginate(10)->withQueryString();

        return view('admin.achievements.index', [
            'achievements' => $achievements,
            'search' => $search,
            'sort' => $sort,
            'headerImageUrl' => PortalPageSetting::headerImageUrl('achievements'),
        ]);
    }

    public function create(): View
    {
        return view('admin.achievements.form', ['achievement' => new Achievement, ...$this->options()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $incomingFiles = array_filter((array) $request->file('photos', []));
        if (count($incomingFiles) > 8) {
            throw \Illuminate\Validation\ValidationException::withMessages(['photos' => 'Choose up to 8 gallery images.']);
        }
        $uploads = $this->storeUploads($request);
        if (($request->hasFile('cover_image') && ! $uploads['cover']) || count($uploads['photos']) !== count($incomingFiles)) {
            $this->deletePaths(array_filter([$uploads['cover'], ...$uploads['photos']]));
            return back()->withInput()->withErrors(['cover_image' => 'An image could not be saved. Please try again.']);
        }
        try {
            DB::transaction(function () use ($data, $uploads) {
                if ($data['is_featured']) Achievement::query()->update(['is_featured' => false]);
                Achievement::create([...$data, 'cover_image' => $uploads['cover'], 'photos' => $uploads['photos']]);
            });
        } catch (Throwable $exception) {
            $this->deletePaths(array_filter([$uploads['cover'], ...$uploads['photos']]));
            throw $exception;
        }

        return redirect()->route('admin.achievements.index')->with('success', 'Achievement added to the public Achievements & Awards page.');
    }

    public function edit(Achievement $achievement): View
    {
        return view('admin.achievements.form', ['achievement' => $achievement, ...$this->options()]);
    }

    public function update(Request $request, Achievement $achievement): RedirectResponse
    {
        $data = $this->validated($request, $achievement);
        $removePhotos = array_values(array_intersect($request->input('remove_photos', []), $achievement->photos ?? []));
        unset($data['remove_photos']);
        $retainedCount = count(array_diff($achievement->photos ?? [], $removePhotos));
        $incomingFiles = array_filter((array) $request->file('photos', []));
        $incomingCount = count($incomingFiles);
        if ($retainedCount + $incomingCount > 8) {
            throw \Illuminate\Validation\ValidationException::withMessages(['photos' => 'There may be no more than 8 gallery images. Remove an existing image or choose fewer files.']);
        }
        $uploads = $this->storeUploads($request);
        if (($request->hasFile('cover_image') && ! $uploads['cover']) || count($uploads['photos']) !== $incomingCount) {
            $this->deletePaths(array_filter([$uploads['cover'], ...$uploads['photos']]));
            return back()->withInput()->withErrors(['cover_image' => 'An image could not be saved. Please try again.']);
        }
        try {
            $oldPaths = DB::transaction(function () use ($achievement, $data, $uploads, $request, $removePhotos) {
                $record = Achievement::query()->lockForUpdate()->findOrFail($achievement->id);
                $oldPaths = array_filter([$record->cover_image, ...($record->photos ?? [])]);
                if ($data['is_featured']) Achievement::query()->whereKeyNot($record->id)->update(['is_featured' => false]);
                $photos = collect($record->photos ?? [])->reject(fn ($path) => in_array($path, $removePhotos, true))->values()->all();
                $record->fill($data);
                if ($uploads['cover']) $record->cover_image = $uploads['cover'];
                elseif ($request->boolean('remove_cover')) $record->cover_image = null;
                $record->photos = [...$photos, ...$uploads['photos']];
                $record->save();
                return $oldPaths;
            });
        } catch (Throwable $exception) {
            $this->deletePaths(array_filter([$uploads['cover'], ...$uploads['photos']]));
            throw $exception;
        }

        $newPaths = array_filter([$achievement->fresh()->cover_image, ...($achievement->fresh()->photos ?? [])]);
        $this->deletePaths(array_diff($oldPaths, $newPaths));

        return redirect()->route('admin.achievements.index')->with('success', 'Achievement updated successfully.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $paths = DB::transaction(function () use ($achievement) {
            $record = Achievement::query()->lockForUpdate()->findOrFail($achievement->id);
            $paths = array_filter([$record->cover_image, ...($record->photos ?? [])]);
            $record->delete();
            return $paths;
        });
        $this->deletePaths($paths);

        return redirect()->route('admin.achievements.index')->with('success', 'Achievement deleted successfully.');
    }

    private function validated(Request $request, ?Achievement $achievement = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'achievement_year' => ['required', 'integer', 'between:1900,2100'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'recognition_level' => ['required', Rule::in(self::LEVELS)],
            'achievement_type' => ['required', Rule::in(self::TYPES)],
            'awarding_body' => ['nullable', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'],
            'icon' => ['required', Rule::in(self::ICONS)],
            'is_featured' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_alt' => ['nullable', 'string', 'max:180'],
            'photos' => ['nullable', 'array', 'max:8'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'remove_cover' => ['nullable', 'boolean'],
            'remove_photos' => ['nullable', 'array', 'max:8'],
            'remove_photos.*' => ['string', 'max:255'],
        ], ['cover_image.max' => 'The cover image must not exceed 10 MB.', 'photos.*.max' => 'Each gallery image must not exceed 10 MB.']);
        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['cover_image'], $data['photos'], $data['remove_cover'], $data['remove_photos']);

        return $data;
    }

    private function storeUploads(Request $request): array
    {
        $cover = $request->file('cover_image')?->store('achievements', 'public');
        $photos = collect($request->file('photos', []))->map(fn ($file) => $file->store('achievements', 'public'))->filter()->values()->all();
        return ['cover' => $cover, 'photos' => $photos];
    }

    private function options(): array
    {
        return ['categories' => self::CATEGORIES, 'levels' => self::LEVELS, 'types' => self::TYPES, 'icons' => self::ICONS];
    }

    private function deletePaths(array $paths): void
    {
        foreach (array_unique($paths) as $path) {
            if (is_string($path) && preg_match('~\Aachievements/[a-zA-Z0-9_-]+\.(?:jpg|jpeg|png|webp)\z~i', $path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
