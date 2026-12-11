<?php

declare(strict_types=1);

namespace App\Support;

use Flight;

/**
 * Rendu d'une vue dans un layout.
 */
final class View
{
    private function __construct()
    {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function page(string $view, array $data = [], string $layout = 'client'): void
    {
        $content = Flight::view()->fetch($view, $data);

        Flight::render('layouts/' . $layout, $data + ['content' => $content]);
    }
}
