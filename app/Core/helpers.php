<?php

declare(strict_types=1);

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        static $base = null;
        if ($base === null) {
            $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
            $dir = dirname($scriptName);
            $base = ($dir === '/' || $dir === '\\') ? '' : str_replace('\\', '/', $dir);
        }

        $cleanPath = ltrim($path, '/');
        if (empty($base)) {
            return '/' . $cleanPath;
        }

        return rtrim($base, '/') . '/' . $cleanPath;
    }
}
