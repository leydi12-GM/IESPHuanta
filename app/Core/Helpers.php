<?php

function base_path(): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $dir = str_replace('\\', '/', dirname($script));
    if (substr($dir, -7) === '/public') {
        $dir = substr($dir, 0, -7);
    }
    $dir = rtrim($dir, '/');
    return $dir;
}

function url(string $path = ''): string
{
    $base = base_path();
    $path = ltrim($path, '/');
    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return $base . '/' . $path;
}

function asset(string $path): string
{
    $base = base_path();
    $path = ltrim($path, '/');
    return ($base === '' ? '' : $base) . '/' . $path;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function current_route(): string
{
    $url = $_GET['url'] ?? '';
    if ($url === '' && isset($_SERVER['REQUEST_URI'])) {
        $uriPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
        $base = base_path();
        if ($base !== '' && strpos($uriPath, $base) === 0) {
            $uriPath = substr($uriPath, strlen($base));
        }
        $url = $uriPath;
    }
    return trim($url, '/');
}

function set_flash(string $key, string $type, string $message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'][$key] = ['type' => $type, 'message' => $message];
}

function get_flash(string $key): ?array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['flash'][$key])) {
        $flash = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $flash;
    }
    return null;
}

function program_route_slug(string $dbSlug): string
{
    if ($dbSlug === 'industrias-de-alimentos-y-bebidas') {
        return 'industrias-alimentarias';
    }
    return $dbSlug;
}
