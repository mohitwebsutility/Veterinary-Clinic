<?php
/**
 * English (LTR) and Arabic (RTL). The choice is stored in a cookie and the session.
 */
declare(strict_types=1);

if (!defined('DQ_APP')) {
    http_response_code(403);
    exit('Forbidden');
}

function init_language(): void
{
    $allowed = ['en', 'ar'];
    $requested = $_GET['lang'] ?? '';
    if (!is_string($requested) || !in_array($requested, $allowed, true)) {
        $requested = $_COOKIE['dq_lang'] ?? 'en';
    }
    if (!is_string($requested) || !in_array($requested, $allowed, true)) {
        $requested = 'en';
    }

    $GLOBALS['CURRENT_LANG'] = $requested;
    $GLOBALS['LANG'] = require DQ_ROOT . '/lang/' . $requested . '.php';
    $_SESSION['lang'] = $requested;

    if (($_COOKIE['dq_lang'] ?? '') !== $requested) {
        setcookie('dq_lang', $requested, [
            'expires' => time() + 365 * 24 * 60 * 60,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
    }
}

function current_lang(): string
{
    return $GLOBALS['CURRENT_LANG'] ?? 'en';
}

function is_rtl(): bool
{
    return current_lang() === 'ar';
}

/**
 * Translation lookup. Dot keys walk nested arrays, e.g. t('nav.home').
 */
function lang(string $key, mixed $default = null): mixed
{
    $node = $GLOBALS['LANG'] ?? [];
    foreach (explode('.', $key) as $part) {
        if (!is_array($node) || !array_key_exists($part, $node)) {
            return $default ?? $key;
        }
        $node = $node[$part];
    }
    return $node;
}

function t(string $key): string
{
    $value = lang($key, $key);
    return is_string($value) ? $value : $key;
}
