<?php

namespace App\Http\Controllers;

use App\Services\InitiativeCatalog;
use Illuminate\View\View;

class InitiativesController extends Controller
{
    public function show(string $slug, InitiativeCatalog $catalog): View
    {
        abort_unless(config('initiative_catalog.source') === 'scip', 404);
        $initiative = $catalog->findDetail($slug);
        abort_if($initiative === null, 404);

        $initiative['domain_slug'] = config('initiative_catalog.domain_slugs.'.$initiative['kategori_kod']);
        $initiative['images'] = collect($initiative['gambar_bukti'])->map(function ($caption, $index) use ($initiative) {
            $path = 'images/inisiatif/'.$initiative['id'].'-'.($index + 1).'.jpg';
            return file_exists(public_path($path)) ? ['path' => $path, 'caption' => $caption] : null;
        })->filter()->values()->all();
        return view('pages.initiative-detail', compact('initiative'));
    }
}
