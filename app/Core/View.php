<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'site'): string
    {
        $content = self::capture(dirname(__DIR__, 2) . '/views/' . $view . '.php', $data);
        if ($layout === null) {
            return $content;
        }
        $title = (string) ($data['title'] ?? 'CauVang Bakery - Best Bakery In Town!');
        return self::capture(
            dirname(__DIR__, 2) . '/views/layouts/' . $layout . '.php',
            $data + ['content' => $content, 'title' => $title]
        );
    }

    private static function capture(string $file, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require $file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return (string) ob_get_clean();
    }
}
