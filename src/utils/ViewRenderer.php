<?php

declare(strict_types=1);

namespace App\utils;

use Exception;

class ViewRenderer
{
    public function render(string $view, array $data = []): string
    {
        $viewPath = __DIR__ . '/../../views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            throw new Exception("View not found: $view");
        }

        extract($data);

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        ob_start();
        require __DIR__ . '/../../views/layout.php';

        return (string) ob_get_clean();
    }
}
