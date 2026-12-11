<?php
declare(strict_types=1);

function e(mixed $v): string
{
    return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Strips tags and decodes entities; the result is plain text (still pass it through e() when printing). */
function plain_text(string $html): string
{
    $html = preg_replace('#<(script|style)\b[^>]*>.*?</\1\s*>#is', '', $html) ?? $html;
    $html = preg_replace('#<br\b[^>]*>|</(p|div|li)\s*>#i', "\n", $html) ?? $html;
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace("/\n{3,}/", "\n\n", $text) ?? $text);
}

/** Reads a string request value; arrays (e.g. ?x[]=1) and missing keys give $default. */
function input(array $src, string $key, string $default = ''): string
{
    $v = $src[$key] ?? null;
    return is_string($v) ? $v : $default;
}

/** Reads a configuration value from the environment (.env or real env vars). */
function env(string $key, string $default = ''): string
{
    $v = getenv($key);
    return $v === false ? $default : $v;
}

/** True when a payment gateway's credential values are all non-empty. */
function payment_configured(array $config): bool
{
    foreach ($config as $v) {
        if (trim((string) $v) === '') {
            return false;
        }
    }
    return $config !== [];
}

function is_https(): bool
{
    $https = $_SERVER['HTTPS'] ?? '';
    return $https !== '' && strtolower((string) $https) !== 'off';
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

/**
 * The logged-in user row, or null. If the session points at a user that no
 * longer exists (deleted by an admin), the session login keys are cleared.
 */
function session_user(): ?array
{
    $id = current_user_id();
    if ($id === null) {
        return null;
    }
    $user = (new \App\Repositories\UserRepository(\App\Core\Database::connection()))->find($id);
    if ($user === null) {
        unset($_SESSION['user_id'], $_SESSION['role_id'], $_SESSION['name']);
    }
    return $user;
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

/** Hidden CSRF input; put it inside every POST form. */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(\App\Core\Csrf::token()) . '">';
}
