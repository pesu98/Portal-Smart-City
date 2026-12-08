<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalInitiative;
use App\Models\PortalPageSetting;
use App\Services\InitiativeCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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

    public function index(Request $request, InitiativeCatalog $catalog): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'sort' => ['nullable', Rule::in(['newest', 'oldest'])],
        ]);
        $search = $filters['search'] ?? '';
        $sort = $filters['sort'] ?? 'newest';
        $initiatives = $catalog->adminListing()
            ->map(function (array $record): array {
                $adminManaged = (bool) ($record['admin_managed'] ?? false);
                $adminId = $adminManaged ? (int) substr((string) $record['id'], 4) : null;
                $imagePath = data_get($record, 'images.0.path');

                if (! $imagePath && ! $adminManaged && filled($record['id'] ?? null)) {
                    $localImage = 'images/inisiatif/'.$record['id'].'-1.jpg';
                    $imagePath = is_file(public_path($localImage)) ? $localImage : null;
                }

                return [
                    'name' => $record['nama'],
                    'slug' => $record['slug'],
                    'domain' => $record['kategori_penarafan'] ?? $record['kategori'],
                    'status' => $record['status'],
                    'publication_status' => $record['publication_status'] ?? 'published',
                    'source' => ($adminManaged || ! empty($record['portal_initiative_id'])) ? 'Admin managed' : 'Portal catalogue',
                    'admin_id' => $record['portal_initiative_id'] ?? $adminId,
                    'catalog_override' => (bool) ($record['catalog_override'] ?? false),
                    'edit_url' => ($record['portal_initiative_id'] ?? null)
                        ? route('admin.initiatives.edit', $record['portal_initiative_id'])
                        : route('admin.initiatives.catalog.edit', $record['slug']),
                    'image_url' => $imagePath ? asset($imagePath) : null,
                    'preview_url' => ($record['portal_initiative_id'] ?? null)
                        ? route('admin.initiatives.preview', $record['portal_initiative_id'])
                        : route('initiatives.show', ['slug' => $record['slug']]),
                    'sort_order' => (int) ($record['susunan'] ?? 0),
                    'year' => isset($record['tahun_siap']) ? (int) $record['tahun_siap'] : null,
                ];
            });

        // ParkMax is presented as the featured initiative on the public page,
        // outside the SCIP catalogue and the admin-managed records table.
        $parkmax = collect(config('initiative_samples', []))->first(
            fn (array $record) => str_contains(strtolower($record[0] ?? ''), 'parkmax')
        );
        if ($parkmax && ! $initiatives->contains(fn (array $item) => str_contains(strtolower($item['name']), 'parkmax'))) {
            $initiatives->prepend([
                'name' => $parkmax[0],
                'slug' => 'parkmax',
                'domain' => 'Smart Mobility',
                'status' => 'Featured on public page',
                'publication_status' => 'published',
                'source' => 'Public featured page',
                'admin_id' => null,
                'edit_url' => null,
                'catalog_override' => false,
                'image_url' => null,
                'preview_url' => route('parkmax'),
                'sort_order' => 0,
                'year' => null,
            ]);
        }

        $needle = mb_strtolower($search);
        $initiatives = $initiatives
            ->filter(fn (array $item) => $needle === '' || str_contains(mb_strtolower($item['name']), $needle))
            ->sort(function (array $left, array $right) use ($sort): int {
                if ($left['year'] === null && $right['year'] !== null) return 1;
                if ($left['year'] !== null && $right['year'] === null) return -1;

                $yearCompare = ($left['year'] ?? 0) <=> ($right['year'] ?? 0);
                if ($sort === 'newest') $yearCompare *= -1;
                if ($yearCompare !== 0) return $yearCompare;

                return $left['sort_order'] <=> $right['sort_order'];
            })
            ->values();

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $initiatives = new LengthAwarePaginator(
            $initiatives->forPage($currentPage, $perPage)->values(),
            $initiatives->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        return view('admin.initiatives.index', [
            'initiatives' => $initiatives,
            'search' => $search,
            'sort' => $sort,
            'headerImageUrl' => PortalPageSetting::headerImageUrl('initiatives'),
        ]);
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

        $message = $data['publication_status'] === 'draft'
            ? 'Initiative saved as a draft. It is hidden from the public portal.'
            : 'Initiative published on the public portal.';

        return redirect()->route('admin.initiatives.index')->with('success', $message);
    }

    public function edit(PortalInitiative $initiative): View
    {
        return view('admin.initiatives.form', [
            'initiative' => $initiative,
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function editCatalog(string $slug, InitiativeCatalog $catalog): View
    {
        $record = $catalog->all(true)->first(fn (array $item) => $item['slug'] === $slug);
        abort_unless($record && empty($record['admin_managed']), 404);

        $initiative = new PortalInitiative([
            'slug' => $record['slug'],
            'name' => $record['nama'],
            'category_code' => $record['kategori_kod'],
            'theme' => $record['tema'] ?? null,
            'phase' => $record['fasa'] ?? null,
            'status' => $record['status'],
            'publication_status' => $record['publication_status'] ?? 'published',
            'completion_year' => $record['tahun_siap'] ?? null,
            'lead_department' => $record['jabatan'] ?? null,
            'summary' => $record['ringkasan'],
            'overview' => $record['keterangan'],
            'public_url' => $record['pautan_url'] ?? null,
            'link_access' => $record['pautan_akses'] ?? 'Tiada pautan',
            'related_indicators' => $record['kaitan_indikator'] ?? null,
            'features' => collect($record['ciri_utama'] ?? [])->map(fn ($feature) => is_array($feature)
                ? ['title' => $feature['title'] ?? '', 'description' => $feature['description'] ?? '']
                : ['title' => (string) $feature, 'description' => ''])->all(),
            'objectives' => $record['objectives'] ?? [],
            'statistics' => collect($record['butiran_tambahan'] ?? [])->map(fn ($detail) => [
                'label' => $detail['label'] ?? '',
                'value' => $detail['value'] ?? '',
                'unit' => '',
            ])->all(),
        ]);

        $legacyImage = 'images/inisiatif/'.$record['id'].'-1.jpg';
        $catalogImageUrl = is_file(public_path($legacyImage)) ? asset($legacyImage) : null;

        return view('admin.initiatives.form', [
            'initiative' => $initiative,
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
            'catalogSlug' => $slug,
            'catalogImageUrl' => $catalogImageUrl,
            'catalogHeaderImageUrl' => ! empty($record['header_image']) ? asset($record['header_image']) : null,
        ]);
    }

    public function updateCatalog(Request $request, string $slug, InitiativeCatalog $catalog): RedirectResponse
    {
        $record = $catalog->all(true)->first(fn (array $item) => $item['slug'] === $slug);
        abort_unless($record && (empty($record['admin_managed']) || ! empty($record['catalog_override'])), 404);

        // A catalogue page keeps its existing public URL when it becomes editable.
        $request->merge(['slug' => $slug]);
        $data = $this->validated($request, PortalInitiative::query()->where('slug', $slug)->first(), $slug);
        $imagePath = $request->file('image')?->store('initiatives', 'public');
        $headerImagePath = $request->file('header_image')?->store('initiatives', 'public');
        if (($request->hasFile('image') && ! $imagePath) || ($request->hasFile('header_image') && ! $headerImagePath)) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            if ($headerImagePath) Storage::disk('public')->delete($headerImagePath);
            $field = $request->hasFile('header_image') && ! $headerImagePath ? 'header_image' : 'image';
            return back()->withInput()->withErrors([$field => 'Imej tidak dapat disimpan. Sila cuba lagi.']);
        }

        try {
            DB::transaction(function () use ($slug, $data, $imagePath, $headerImagePath) {
                $initiative = PortalInitiative::query()->where('slug', $slug)->lockForUpdate()->first() ?? new PortalInitiative;
                $initiative->fill($this->payload($data, $imagePath ?? $initiative->image_path, $headerImagePath ?? $initiative->header_image_path, $initiative->id, true));
                $initiative->save();
            });
        } catch (Throwable $exception) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            if ($headerImagePath) Storage::disk('public')->delete($headerImagePath);
            throw $exception;
        }

        $message = $data['publication_status'] === 'draft'
            ? 'Initiative saved as a draft. It is hidden from the public portal.'
            : 'Initiative published on the public portal.';

        return redirect()->route('admin.initiatives.index')->with('success', $message);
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

        $message = $data['publication_status'] === 'draft'
            ? 'Initiative saved as a draft. It is hidden from the public portal.'
            : 'Initiative published on the public portal.';

        return redirect()->route('admin.initiatives.index')->with('success', $message);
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

    private function validated(Request $request, ?PortalInitiative $initiative = null, ?string $catalogSlug = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:190', 'regex:/^[a-z0-9-]+$/', Rule::unique('portal_initiatives', 'slug')->ignore($initiative?->id)],
            'category_code' => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'theme' => ['nullable', 'string', 'max:160'],
            'phase' => ['nullable', 'string', 'max:40'],
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'publication_status' => ['required', Rule::in(['published', 'draft'])],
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
        if ($candidateSlug !== $catalogSlug && $this->slugExistsInStaticCatalog($candidateSlug)) {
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

    private function payload(array $data, ?string $imagePath, ?string $headerImagePath = null, ?int $ignoreId = null, bool $allowStaticSlug = false): array
    {
        $baseSlug = filled($data['slug'] ?? null) ? $data['slug'] : (Str::slug($data['name']) ?: 'initiative');
        $slug = $baseSlug;
        $suffix = 2;
        while (PortalInitiative::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()
            || (! $allowStaticSlug && $this->slugExistsInStaticCatalog($slug))) {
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
