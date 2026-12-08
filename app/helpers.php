<?php
declare(strict_types=1);

function e(mixed $v): string
{
    return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Strips tags and decodes entities; the result is plain text (still pass it through e() when printing). */
function plain_text(string $html): string
{
    return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}

function money(int $vnd): string
{
    return number_format($vnd, 0, ',', '.') . 'đ';
}

function url(string $path = '/'): string
{
    $base = rtrim((string) ($GLOBALS['config']['base_url'] ?? ''), '/');
    return $base . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function flash(string $type, string $message): void
{
    $_SESSION['flashes'][] = ['type' => $type, 'message' => $message];
}

/** @return array<array{type:string,message:string}> */
function take_flashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $flashes;
}

function old(string $key, string $default = ''): string
{
    return (string) ($_SESSION['old'][$key] ?? $default);
}

/**
 * Renders views/partials/page-hero.php. $slot is trusted HTML from the caller;
 * every other value is escaped by the partial.
 */
function page_hero(string $script, string $title, string $titleAccent = '', string $variant = 'full', string $slot = ''): string
{
    $render = static function () use ($script, $title, $titleAccent, $variant, $slot): string {
        ob_start();
        require dirname(__DIR__) . '/views/partials/page-hero.php';
        return (string) ob_get_clean();
    };
    return $render();
}
