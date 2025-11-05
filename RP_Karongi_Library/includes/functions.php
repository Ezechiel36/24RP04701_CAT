<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function config(): array {
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/config.php';
    }
    return $config;
}

function detect_base_url(): string {
    static $base = null;
    if ($base !== null) return $base;
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : '';
    $appRoot = realpath(dirname(__DIR__)); // project root (parent of includes)
    if ($docRoot && $appRoot) {
        $docRoot = str_replace('\\', '/', rtrim($docRoot, '/'));
        $appRoot = str_replace('\\', '/', rtrim($appRoot, '/'));
        if (strpos($appRoot, $docRoot) === 0) {
            $relative = substr($appRoot, strlen($docRoot)); // like /Karongi Library
            $segments = array_filter(explode('/', $relative));
            $segments = array_map('rawurlencode', $segments);
            $base = empty($segments) ? '' : '/' . implode('/', $segments);
            return $base;
        }
    }
    // Fallback to config if detection fails
    $confBase = rtrim(config()['app']['base_url'] ?? '', '/');
    return $confBase;
}

function base_url(string $path = ''): string {
    $base = detect_base_url();
    $path = '/' . ltrim($path, '/');
    return $base . $path;
}

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function is_admin(): bool {
    return is_logged_in() && ($_SESSION['user']['role'] ?? 'student') === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: ' . base_url('/login.php?msg=Please+login'));
        exit;
    }
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function flash(string $key): ?string {
    if (!isset($_SESSION['flash'][$key])) return null;
    $msg = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function set_flash(string $key, string $message): void {
    $_SESSION['flash'][$key] = $message;
}
