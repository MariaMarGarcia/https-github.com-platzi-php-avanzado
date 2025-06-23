<?php

if (!function_exists('root_path')) {
    function root_path(string $path): string
    {
        // return __DIR__ . '/../';
        return dirname(__DIR__) . '/' . normalize_path($path);
    }
}

if (!function_exists('normalize_path')) {
    function normalize_path(string $path): string
    {
        return trim($path, '/');
    }
}

if (!function_exists('view')) {
    function view(string $view, array $data = []): void
    {
        extract($data);

        $filePath = root_path("resources/{$view}.template.php");

        require $filePath;
    }
}

if (!function_exists('old')) { 
    function old (string $key, mixed $default = null): mixed 
    {
        return $_POST[$key] ?? $default;
    }
}

if (!function_exists('requestIs')) {
    function requestIs(string $uri)
    {
        return $_SERVER['REQUEST_URI'] === '/' . normalize_path($uri);
    }
}
