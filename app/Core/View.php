<?php

declare(strict_types=1);

namespace App\Core;

/**
 * View renderer: plain PHP templates + a layout.
 */
final class View
{
    /** @var array<string, mixed> */
    private static array $shared = [];

    public static function share(string $key, mixed $value): void
    {
        self::$shared[$key] = $value;
    }

    /** @param array<string, mixed> $data */
    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        self::loadIcons();
        $content = self::capture($view, $data);
        if ($layout === null) {
            echo $content;
            return;
        }
        echo self::capture($layout, array_merge($data, ['content' => $content]));
    }

    /** @param array<string, mixed> $data */
    public static function partial(string $view, array $data = []): void
    {
        echo self::capture($view, $data);
    }

    /**
     * Render a view to a string.
     * @param array<string, mixed> $data
     */
    public static function capture(string $view, array $data = []): string
    {
        self::loadIcons();
        $file = BMM_ROOT . '/views/' . $view . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            throw new \RuntimeException('View not found: ' . $view);
        }

        extract(array_merge(self::$shared, $data), EXTR_SKIP);

        ob_start();
        try {
            require $file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return (string) ob_get_clean();
    }

    private static function loadIcons(): void
    {
        if (!function_exists('icon')) {
            require_once BMM_ROOT . '/views/partials/icons.php';
        }
    }

    public static function exists(string $view): bool
    {
        return is_file(BMM_ROOT . '/views/' . $view . '.php');
    }
}
