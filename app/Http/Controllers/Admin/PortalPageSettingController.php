<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalPageSetting;
use App\Services\PortalPageHeader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PortalPageSettingController extends Controller
{
    public function index(PortalPageHeader $headerManager): View
    {
        $pageGroups = $headerManager->pageGroups();
        $pages = $headerManager->allPages();
        $settings = PortalPageSetting::query()
            // Keep the old shared indicator image available as a fallback for
            // indicator-specific cards, without showing its own manager card.
            ->whereIn('page_key', array_unique([...array_keys($pages), 'indicator-details']))
            ->get()
            ->keyBy('page_key');

        return view('admin.page-headers.index', compact('pageGroups', 'settings'));
    }

    public function update(Request $request, string $page, PortalPageHeader $headerManager): RedirectResponse
    {
        abort_unless(array_key_exists($page, $headerManager->allPages()), 404);

        $request->validate([
            'header_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'remove_header_image' => ['nullable', 'boolean'],
        ]);

        $newPath = null;
        if ($request->hasFile('header_image')) {
            $newPath = $request->file('header_image')->storePublicly('page-headers', 'public');
            if (! $newPath) {
                throw ValidationException::withMessages(['header_image' => 'The header image could not be saved. Please try again.']);
            }
        }

        try {
            $oldPath = DB::transaction(function () use ($page, $request, $newPath): ?string {
                $setting = PortalPageSetting::query()->firstOrNew(['page_key' => $page]);
                $oldPath = $setting->header_image_path;

                if ($newPath !== null) {
                    $setting->header_image_path = $newPath;
                } elseif ($request->boolean('remove_header_image')) {
                    $setting->header_image_path = null;
                }

                $setting->save();

                return $oldPath;
            });
        } catch (\Throwable $exception) {
            if ($newPath !== null) {
                Storage::disk('public')->delete($newPath);
            }

            throw $exception;
        }

        if ($oldPath && ($newPath !== null || $request->boolean('remove_header_image'))) {
            Storage::disk('public')->delete($oldPath);
        }

        $message = $request->boolean('remove_header_image') && $newPath === null
            ? 'The page header image was removed. The default image is now shown.'
            : 'The page header image was updated.';

        if ($request->boolean('return_to_manager')) {
            return redirect()->to(route('admin.page-headers.index').'#header-'.$page, 303)
                ->with('success', $message);
        }

        return back()->with('success', $message);
    }
}
