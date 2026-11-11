<?php

namespace App\Core;

use RuntimeException;

class View
{
    public static function render(string $viewPath, array $data = [], ?string $layout = 'app'): void
    {
        // Extract variables to local scope
        extract($data);

        $baseDir = dirname(__DIR__, 2) . '/resources/views/';
        $viewFile = $baseDir . $viewPath . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("View file tidak ditemukan: {$viewFile}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = $baseDir . 'layouts/' . $layout . '.php';
            if (!file_exists($layoutFile)) {
                throw new RuntimeException("Layout file tidak ditemukan: {$layoutFile}");
            }
            require $layoutFile;
        } else {
            echo $content;
        }
    }
}
