<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalInitiative;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class InitiativeController extends Controller
{
    private const CATEGORIES = [
        'SG' => 'Smart Governance', 'SE' => 'Smart Economy', 'SP' => 'Smart People',
        'SL' => 'Smart Living', 'SM' => 'Smart Mobility', 'SEnv' => 'Smart Environment',
        'SD' => 'Smart Infrastructure',
    ];

    private const STATUSES = [
        'Telah dilaksanakan' => 'selesai',
        'Sedang dilaksanakan' => 'dalam_pelaksanaan',
        'Belum dilaksanakan' => 'belum_bermula',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'sort' => ['nullable', Rule::in(['newest', 'oldest'])],
        ]);
        $search = $filters['search'] ?? '';
        $sort = $filters['sort'] ?? 'newest';
        $initiatives = PortalInitiative::query()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->orderBy('sort_order')
            ->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc')
            ->paginate(10)->withQueryString();

        return view('admin.initiatives.index', compact('initiatives', 'search', 'sort'));
    }

    public function create(): View
    {
        return view('admin.initiatives.form', [
            'initiative' => new PortalInitiative,
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $imagePath = $request->file('image')?->store('initiatives', 'public');
        $headerImagePath = $request->file('header_image')?->store('initiatives', 'public');
        if (($request->hasFile('image') && ! $imagePath) || ($request->hasFile('header_image') && ! $headerImagePath)) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            if ($headerImagePath) Storage::disk('public')->delete($headerImagePath);
            $field = $request->hasFile('header_image') && ! $headerImagePath ? 'header_image' : 'image';
            return back()->withInput()->withErrors([$field => 'Imej tidak dapat disimpan. Sila cuba lagi.']);
        }

        try {
            DB::transaction(fn () => PortalInitiative::create($this->payload($data, $imagePath, $headerImagePath)));
        } catch (Throwable $exception) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            if ($headerImagePath) Storage::disk('public')->delete($headerImagePath);
            throw $exception;
        }

        return redirect()->route('admin.initiatives.index')->with('success', 'Initiative created and added to the public portal.');
    }

    public function edit(PortalInitiative $initiative): View
    {
        return view('admin.initiatives.form', [
            'initiative' => $initiative,
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, PortalInitiative $initiative): RedirectResponse
    {
        $data = $this->validated($request, $initiative);
        $imagePath = $request->file('image')?->store('initiatives', 'public');
        $headerImagePath = $request->file('header_image')?->store('initiatives', 'public');
        if (($request->hasFile('image') && ! $imagePath) || ($request->hasFile('header_image') && ! $headerImagePath)) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            if ($headerImagePath) Storage::disk('public')->delete($headerImagePath);
            $field = $request->hasFile('header_image') && ! $headerImagePath ? 'header_image' : 'image';
            return back()->withInput()->withErrors([$field => 'Imej tidak dapat disimpan. Sila cuba lagi.']);
        }

        try {
            [$oldPath, $oldHeaderPath] = DB::transaction(function () use ($initiative, $data, $imagePath, $headerImagePath, $request) {
                $record = PortalInitiative::query()->lockForUpdate()->findOrFail($initiative->id);
                $oldPath = $record->image_path;
                $oldHeaderPath = $record->header_image_path;
                $record->fill($this->payload(
                    $data,
                    $imagePath ?? ($request->boolean('remove_image') ? null : $oldPath),
                    $headerImagePath ?? ($request->boolean('remove_header_image') ? null : $oldHeaderPath),
                    $record->id
                ));
                $record->save();
                return [$oldPath, $oldHeaderPath];
            });
        } catch (Throwable $exception) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            if ($headerImagePath) Storage::disk('public')->delete($headerImagePath);
            throw $exception;
        }

        if ($oldPath && ($imagePath || $request->boolean('remove_image'))) {
            $this->deleteImage($oldPath);
        }
        if ($oldHeaderPath && ($headerImagePath || $request->boolean('remove_header_image'))) {
            $this->deleteImage($oldHeaderPath);
        }

        return redirect()->route('admin.initiatives.index')->with('success', 'Initiative updated successfully.');
    }

    public function destroy(PortalInitiative $initiative): RedirectResponse
    {
        [$path, $headerPath] = DB::transaction(function () use ($initiative) {
            $record = PortalInitiative::query()->lockForUpdate()->findOrFail($initiative->id);
            $path = $record->image_path;
            $headerPath = $record->header_image_path;
            $record->delete();
            return [$path, $headerPath];
        });
        if ($path) $this->deleteImage($path);
        if ($headerPath) $this->deleteImage($headerPath);

        return redirect()->route('admin.initiatives.index')->with('success', 'Initiative removed from the public portal.');
    }

    private function validated(Request $request, ?PortalInitiative $initiative = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:190', 'regex:/^[a-z0-9-]+$/', Rule::unique('portal_initiatives', 'slug')->ignore($initiative?->id)],
            'category_code' => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'theme' => ['nullable', 'string', 'max:160'],
            'phase' => ['nullable', 'string', 'max:40'],
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'completion_year' => ['nullable', 'integer', 'between:2000,2100'],
            'lead_department' => ['nullable', 'string', 'max:180'],
            'summary' => ['required', 'string', 'max:2000'],
            'overview' => ['required', 'string', 'max:20000'],
            'public_url' => ['nullable', 'url:http,https', 'max:2048', 'required_if:link_access,Awam'],
            'link_access' => ['required', Rule::in(['Awam', 'Dalaman', 'Tiada pautan'])],
            'related_indicators' => ['nullable', 'string', 'max:1000'],
            'features' => ['nullable', 'array', 'max:12'],
            'features.*.title' => ['nullable', 'string', 'max:160'],
            'features.*.description' => ['nullable', 'string', 'max:1000'],
            'objectives' => ['nullable', 'array', 'max:12'],
            'objectives.*.title' => ['nullable', 'string', 'max:160'],
            'objectives.*.description' => ['nullable', 'string', 'max:1000'],
            'statistics' => ['nullable', 'array', 'max:12'],
            'statistics.*.label' => ['nullable', 'string', 'max:100'],
            'statistics.*.value' => ['nullable', 'string', 'max:160'],
            'statistics.*.unit' => ['nullable', 'string', 'max:80'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_caption' => ['nullable', 'string', 'max:180'],
            'remove_image' => ['nullable', 'boolean'],
            'header_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'remove_header_image' => ['nullable', 'boolean'],
        ], [
            'public_url.required_if' => 'Masukkan pautan jika akses ditetapkan sebagai Awam.',
            'image.max' => 'Imej mestilah 10 MB atau kurang.',
            'header_image.max' => 'Imej header mestilah 10 MB atau kurang.',
        ]);

        $candidateSlug = filled($data['slug'] ?? null) ? $data['slug'] : Str::slug($data['name']);
        if ($this->slugExistsInStaticCatalog($candidateSlug)) {
            throw ValidationException::withMessages([
                'slug' => 'This URL is already used by a catalogue initiative. Choose a different slug.',
            ]);
        }

        $data['features'] = $this->cleanRows($data['features'] ?? [], ['title', 'description']);
        $data['objectives'] = $this->cleanRows($data['objectives'] ?? [], ['title', 'description']);
        $data['statistics'] = $this->cleanRows($data['statistics'] ?? [], ['label', 'value', 'unit']);
        if ($data['link_access'] !== 'Awam') $data['public_url'] = null;

        return $data;
    }

    private function cleanRows(array $rows, array $keys): array
    {
        return collect($rows)->map(function ($row) use ($keys) {
            return collect($keys)->mapWithKeys(fn ($key) => [$key => trim((string) ($row[$key] ?? ''))])->all();
        })->filter(fn ($row) => collect($row)->contains(fn ($value) => $value !== ''))
            ->values()->all();
    }

    private function payload(array $data, ?string $imagePath, ?string $headerImagePath = null, ?int $ignoreId = null): array
    {
        $baseSlug = filled($data['slug'] ?? null) ? $data['slug'] : (Str::slug($data['name']) ?: 'initiative');
        $slug = $baseSlug;
        $suffix = 2;
        while (PortalInitiative::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()
            || $this->slugExistsInStaticCatalog($slug)) {
            $slug = $baseSlug.'-'.$suffix++;
        }
        $data['slug'] = $slug;
        $data['image_path'] = $imagePath;
        $data['header_image_path'] = $headerImagePath;
        if (! $imagePath) $data['image_caption'] = null;
        unset($data['image'], $data['remove_image'], $data['header_image'], $data['remove_header_image']);
        return $data;
    }

    private function slugExistsInStaticCatalog(string $slug): bool
    {
        $path = config('initiative_catalog.data_file');
        if (! is_file($path)) return false;

        $records = json_decode(file_get_contents($path), true)['initiatives'] ?? [];
        return collect($records)->contains(fn ($record) => ($record['slug'] ?? null) === $slug);
    }

    private function deleteImage(string $path): void
    {
        if (preg_match('~\Ainitiatives/[a-zA-Z0-9_-]+\.(?:jpg|jpeg|png|webp)\z~i', $path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
