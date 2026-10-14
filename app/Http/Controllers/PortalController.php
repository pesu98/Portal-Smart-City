<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function show(string $page): View
    {
        return view('pages.'.$page);
    }

    public function legacy(Request $request, string $page): RedirectResponse
    {
        $url = route($page === 'index' ? 'home' : $page);
        if ($request->getQueryString()) $url .= '?'.$request->getQueryString();
        return redirect()->to($url);
    }

    public function domain(Request $request): RedirectResponse
    {
        $key = $request->query('domain');
        $domains = ['governance', 'economy', 'living', 'people', 'mobility', 'environment', 'infrastructure'];
        return redirect()->route(is_string($key) && in_array($key, $domains, true) ? 'smart-'.$key : 'domains');
    }
}
