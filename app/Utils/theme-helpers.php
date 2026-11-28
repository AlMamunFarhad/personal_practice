<?php

if (!function_exists('theme_asset')) {
    function theme_asset($path = null): string
    {
        $themeName = session('theme_name') ?? (env('WEB_THEME') == null ? 'default' : env('WEB_THEME'));
        $assetPath = "theme-assets/$themeName/$path";

        // If USE_PUBLIC_PREFIX is enabled, add public/ prefix
        if (config('app.use_public_prefix', false)) {
            if (strpos($assetPath, 'public/') !== 0 && strpos($assetPath, 'storage/') !== 0) {
                $assetPath = 'public/' . $assetPath;
            }
        }

        // Bump this value when theme asset URLs or response headers change so
        // browsers do not keep using a stale cached stylesheet.
        return asset($assetPath) . '?v=2';
    }
}

if (!function_exists('theme_root_path')) {
    function theme_root_path(): string
    {
        return session('theme_name') ?? request()->cookie('theme_name') ?? (env('WEB_THEME') == null ? 'default' : env('WEB_THEME'));
    }
}

if (!function_exists('theme_view')) {
    function theme_view(string $key, string $fallback): string
    {
        $theme = theme_root_path();
        $path = base_path('resources/themes/' . $theme . '/file_names.php');
        if (file_exists($path)) {
            $viewFileNames = include($path);
            if (isset($viewFileNames[$key]) && !empty($viewFileNames[$key])) {
                return $viewFileNames[$key];
            }
        }
        if (defined('VIEW_FILE_NAMES') && isset(VIEW_FILE_NAMES[$key]) && !empty(VIEW_FILE_NAMES[$key])) {
            return VIEW_FILE_NAMES[$key];
        }
        return $fallback;
    }
}

// Custom asset helper that fixes double 'public/' issue
if (!function_exists('asset_fix')) {
    function asset_fix($path = null, $secure = null)
    {
        // Remove 'public/' prefix if it exists at the start of the path
        if ($path && strpos($path, 'public/') === 0) {
            $path = substr($path, 7); // Remove 'public/' (7 characters)
        }

        return asset($path, $secure);
    }
}


