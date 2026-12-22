<?php
/**
 * Router for PHP's built-in server only. Apache uses .htaccess instead.
 *   php -S 127.0.0.1:8941 router.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$uri = rawurldecode($uri);

if (preg_match('#^/(config|includes|lang|storage)(/|$)#', $uri) || str_starts_with($uri, '/.git') || preg_match('#\.(sql|md|log|ini)$#i', $uri)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}
if (preg_match('#^/assets/img/uploads/.+\.(php|phtml|phar)$#i', $uri)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}

$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) {
    return false;
}

if ($uri === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    return true;
}

$routes = [
    '#^/(en|ar)/?$#' => ['index.php', []],
    '#^/(en|ar)/about/?$#' => ['about.php', []],
    '#^/(en|ar)/services/?$#' => ['services.php', []],
    '#^/(en|ar)/services/([a-z0-9-]+)/?$#' => ['service.php', ['slug']],
    '#^/(en|ar)/contact/?$#' => ['contact.php', []],
    '#^/(en|ar)/blog/?$#' => ['blog.php', []],
    '#^/(en|ar)/blog/([a-z0-9-]+)/?$#' => ['post.php', ['slug']],
];

foreach ($routes as $pattern => [$script, $names]) {
    if (!preg_match($pattern, $uri, $matches)) {
        continue;
    }
    $_GET['lang'] = $matches[1];
    foreach ($names as $index => $name) {
        $_GET[$name] = $matches[$index + 2];
    }
    require __DIR__ . '/' . $script;
    return true;
}

if (preg_match('#^/(en|ar)(/|$)#', $uri, $matches)) {
    $_GET['lang'] = $matches[1];
}

if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.php';
    return true;
}

http_response_code(404);
require __DIR__ . '/404.php';
return true;
