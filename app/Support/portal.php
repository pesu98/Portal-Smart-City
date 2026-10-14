<?php

/** Resolve existing portal links through Laravel while keeping queries and anchors. */
function portal_url(string $path): string
{
    if ($path === '' || str_starts_with($path, '#') || str_starts_with($path, '?') || preg_match('~^(?:[a-z][a-z0-9+.-]*:|//)~i', $path)) return $path;
    $parts = parse_url($path);
    $name = pathinfo($parts['path'] ?? '', PATHINFO_FILENAME);
    $route = $name === 'index' ? 'home' : $name;
    $url = \Illuminate\Support\Facades\Route::has($route) ? route($route) : url($parts['path'] ?? $path);
    if (isset($parts['query'])) $url .= '?'.$parts['query'];
    if (isset($parts['fragment'])) $url .= '#'.$parts['fragment'];
    return $url;
}
