<?php
/**
 * Shared helpers: URLs, security, settings, mail, uploads.
 */
declare(strict_types=1);

if (!defined('DQ_APP')) {
    http_response_code(403);
    exit('Forbidden');
}

function config(?string $key = null): mixed
{
    $cfg = $GLOBALS['dq_config'] ?? [];
    if ($key === null) {
        return $cfg;
    }
    $node = $cfg;
    foreach (explode('.', $key) as $part) {
        if (!is_array($node) || !array_key_exists($part, $node)) {
            return null;
        }
        $node = $node[$part];
    }
    return $node;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function web_root(): string
{
    $base = config('base_path');
    if (is_string($base) && $base !== '') {
        return rtrim($base, '/');
    }
    return '';
}

function url(string $path = '', ?string $lang = null, array $query = []): string
{
    $lang = $lang ?? current_lang();
    $path = trim($path, '/');
    $built = web_root() . '/' . $lang . '/' . ($path === '' ? '' : $path);
    $query = array_filter($query, static fn ($v) => $v !== null && $v !== '');
    if ($query) {
        $built .= '?' . http_build_query($query);
    }
    return $built;
}

function asset(string $path): string
{
    return web_root() . '/assets/' . ltrim($path, '/');
}

function absolute_url(string $path): string
{
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host . $path;
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

/**
 * Send visitors who open a bare path (or index.php) to /en/ or /ar/.
 */
function redirect_preferred_lang(string $path): void
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
    if (preg_match('#/(en|ar)(/|$)#', $uri)) {
        return;
    }
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'], true)) {
        return;
    }
    $prefer = $_COOKIE['dq_lang'] ?? 'en';
    if (!in_array($prefer, ['en', 'ar'], true)) {
        $prefer = 'en';
    }
    $query = $_GET;
    unset($query['lang']);
    redirect(url($path, $prefer, $query));
}

function csp_nonce(): string
{
    if (empty($GLOBALS['csp_nonce'])) {
        $GLOBALS['csp_nonce'] = rtrim(strtr(base64_encode(random_bytes(16)), '+/', '-_'), '=');
    }
    return $GLOBALS['csp_nonce'];
}

function send_security_headers(): void
{
    header_remove('X-Powered-By');
    $nonce = csp_nonce();
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header('X-XSS-Protection: 0');
    // Pages contain a per-session CSRF token, so they must not sit in a shared cache.
    header('Cache-Control: private, no-cache');
    header('Vary: Cookie');
    $csp = [
        "default-src 'self'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'self'",
        "img-src 'self' data:",
        "font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net",
        "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com",
        "script-src 'self' 'nonce-{$nonce}' https://cdn.jsdelivr.net",
        "frame-src https://maps.google.com https://www.google.com",
        "connect-src 'self'",
        "object-src 'none'",
    ];
    header('Content-Security-Policy: ' . implode('; ', $csp));
}

function render_setup_error(string $detail): never
{
    http_response_code(500);
    $safe = e($detail);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>Clinic website setup</title>';
    echo '<style>body{font-family:Georgia,serif;background:#FBF5E6;color:#1B2A4A;margin:0;padding:3rem 1.25rem}main{max-width:38rem;margin:auto;background:#fff;border-radius:1.25rem;padding:2rem}code{background:#F6D9D9;padding:.1rem .35rem;border-radius:.35rem}</style>';
    echo '</head><body><main><h1>The clinic website needs its database</h1>';
    echo '<p>Create a MySQL database named <code>dqtest_vet</code>, import <code>database.sql</code>, then check the credentials in <code>config/config.php</code> or <code>config/local.php</code>.</p>';
    if ($safe !== '') {
        echo '<p><strong>Detail:</strong> ' . $safe . '</p>';
    }
    echo '</main></body></html>';
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(mixed $token): bool
{
    $known = $_SESSION['csrf'] ?? '';
    return is_string($token) && is_string($known) && $known !== '' && hash_equals($known, $token);
}

function client_ip(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return substr((string) $ip, 0, 45);
}

function rate_limit_ok(string $form, int $max = 6, int $windowSeconds = 3600): bool
{
    $windowSeconds = max(60, $windowSeconds);
    $pdo = db();
    $pdo->exec('DELETE FROM rate_limits WHERE attempted_at < (NOW() - INTERVAL 2 DAY)');
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM rate_limits WHERE ip_address = ? AND form_key = ? AND attempted_at > (NOW() - INTERVAL {$windowSeconds} SECOND)"
    );
    $stmt->execute([client_ip(), $form]);
    if ((int) $stmt->fetchColumn() >= $max) {
        return false;
    }
    $insert = $pdo->prepare('INSERT INTO rate_limits (ip_address, form_key) VALUES (?, ?)');
    $insert->execute([client_ip(), $form]);
    return true;
}

function wants_json(): bool
{
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $xhr = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    return str_contains((string) $accept, 'application/json') || strcasecmp((string) $xhr, 'fetch') === 0;
}

function json_response(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return is_string($value) ? $value : null;
}

function clean_text(string $value, int $max): string
{
    $value = trim((string) (preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? ''));
    if (mb_strlen($value) > $max) {
        $value = mb_substr($value, 0, $max);
    }
    return $value;
}

function animal_types(): array
{
    return ['cat', 'dog', 'bird', 'camel', 'goat', 'sheep', 'horse', 'other'];
}

function valid_phone(string $phone): bool
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    return strlen($digits) >= 7 && strlen($digits) <= 15 && (bool) preg_match('/^[0-9+\-\s()]{7,22}$/', $phone);
}

function settings(): array
{
    static $all = null;
    if ($all !== null) {
        return $all;
    }
    $all = [];
    foreach (db()->query('SELECT setting_key, value_en, value_ar FROM settings') as $row) {
        $all[$row['setting_key']] = $row;
    }
    return $all;
}

function setting(string $key, ?string $lang = null): string
{
    $lang = $lang ?? current_lang();
    $row = settings()[$key] ?? null;
    if (!$row) {
        return '';
    }
    $column = $lang === 'ar' ? 'value_ar' : 'value_en';
    $value = trim((string) ($row[$column] ?? ''));
    if ($value === '') {
        $value = trim((string) ($row['value_en'] ?? ''));
    }
    return $value;
}

function localized(array $row, string $field): string
{
    $lang = current_lang();
    $value = trim((string) ($row[$field . '_' . $lang] ?? ''));
    if ($value === '') {
        $value = trim((string) ($row[$field . '_en'] ?? ''));
    }
    return $value;
}

function safe_url(string $url): string
{
    return preg_match('#^https?://#i', trim($url)) ? trim($url) : '';
}

function tel_href(string $number): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', $number);
}

function whatsapp_href(string $text = ''): string
{
    $number = preg_replace('/\D+/', '', setting('whatsapp')) ?? '';
    $url = 'https://wa.me/' . $number;
    if ($text !== '') {
        $url .= '?text=' . rawurlencode($text);
    }
    return $url;
}

function format_date(?string $value): string
{
    if ($value === null || $value === '') {
        return '';
    }
    $ts = strtotime($value);
    if ($ts === false) {
        return '';
    }
    if (current_lang() === 'ar') {
        $months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
        return (int) date('j', $ts) . ' ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
    }
    return date('j F Y', $ts);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item';
}

function unique_slug(string $table, string $slug, ?int $ignoreId = null): string
{
    if (!in_array($table, ['services', 'blog_posts', 'blog_categories', 'service_categories'], true)) {
        return $slug;
    }
    $base = $slug;
    $i = 2;
    while (true) {
        if ($ignoreId) {
            $stmt = db()->prepare("SELECT id FROM {$table} WHERE slug = ? AND id <> ? LIMIT 1");
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = db()->prepare("SELECT id FROM {$table} WHERE slug = ? LIMIT 1");
            $stmt->execute([$slug]);
        }
        if (!$stmt->fetch()) {
            return $slug;
        }
        $slug = $base . '-' . $i;
        $i++;
    }
}

function safe_html(string $html): string
{
    $html = preg_replace('#<(script|style|iframe|object|embed|link|meta)\b[^>]*>.*?</\1>#is', '', $html) ?? '';
    $html = strip_tags($html, '<p><br><strong><em><b><i><u><ul><ol><li><h2><h3><h4><a><blockquote><span>');
    $html = preg_replace('/\s(on\w+|style|formaction)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? '';
    $html = preg_replace_callback('/<a\b([^>]*)>/i', static function (array $match): string {
        if (!preg_match('/href\s*=\s*("|\')(https?:\/\/[^"\']+)\1/i', $match[1], $href)) {
            return '<a>';
        }
        return '<a href="' . e($href[2]) . '" rel="noopener noreferrer">';
    }, $html) ?? '';
    return $html;
}

function safe_icon(string $icon, string $fallback = 'bi-heart-pulse'): string
{
    return preg_match('/^bi-[a-z0-9-]{2,40}$/', $icon) ? $icon : $fallback;
}

function active_services(): array
{
    static $rows = null;
    if ($rows === null) {
        $rows = db()->query(
            'SELECT id, slug, title_en, title_ar, category_id FROM services WHERE is_active = 1 ORDER BY sort_order, id'
        )->fetchAll();
    }
    return $rows;
}

function send_clinic_email(string $subject, string $body): bool
{
    $to = trim((string) config('mail.to'));
    if ($to === '') {
        $to = setting('email', 'en');
    }
    $from = trim((string) config('mail.from'));
    if ($from === '' || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
        $from = 'noreply@localhost';
    }
    $fromName = (string) (config('mail.from_name') ?: 'Veterinary Clinic – DQTEST');
    $ok = false;
    if (filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $headers = implode("\r\n", [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'From: ' . mb_encode_mimeheader($fromName, 'UTF-8') . " <{$from}>",
        ]);
        $ok = @mail($to, $encodedSubject, $body, $headers);
    }

    $dir = DQ_ROOT . '/storage';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    @file_put_contents(
        $dir . '/mail.log',
        "----\n" . date('c') . " to={$to} sent=" . ($ok ? 'yes' : 'no') . "\n{$subject}\n{$body}\n",
        FILE_APPEND
    );
    return $ok;
}

function save_upload(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        throw new RuntimeException('nofile');
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('upload');
    }
    $max = (int) config('upload_max_bytes');
    if (($file['size'] ?? 0) > $max) {
        throw new RuntimeException('size');
    }
    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        throw new RuntimeException('upload');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $loaders = [
        'image/jpeg' => 'imagecreatefromjpeg',
        'image/png' => 'imagecreatefrompng',
        'image/webp' => 'imagecreatefromwebp',
        'image/gif' => 'imagecreatefromgif',
    ];
    if (!isset($loaders[$mime])) {
        throw new RuntimeException('type');
    }
    $image = $loaders[$mime]($tmp);
    if (!$image) {
        throw new RuntimeException('type');
    }
    $name = bin2hex(random_bytes(8)) . '.webp';
    $dir = DQ_ROOT . '/assets/img/uploads';
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        imagedestroy($image);
        throw new RuntimeException('upload');
    }
    $saved = imagewebp($image, $dir . '/' . $name, 82);
    imagedestroy($image);
    if (!$saved) {
        throw new RuntimeException('upload');
    }
    return 'uploads/' . $name;
}

function delete_upload(?string $relative): void
{
    if ($relative === null || !preg_match('#^uploads/[A-Za-z0-9._-]+$#', $relative)) {
        return;
    }
    $path = DQ_ROOT . '/assets/img/' . $relative;
    if (is_file($path)) {
        @unlink($path);
    }
}

function upload_error_message(string $code): string
{
    return match ($code) {
        'size' => t('form.image_size'),
        'type' => t('form.image_type'),
        default => t('form.image_fail'),
    };
}

function picture(string $relativePng, string $alt, int $size, string $class = ''): string
{
    $webp = preg_replace('/\.png$/', '.webp', $relativePng) ?? $relativePng;
    $classAttr = $class !== '' ? ' class="' . e($class) . '"' : '';
    return '<picture>'
        . '<source srcset="' . e(asset($webp)) . '" type="image/webp">'
        . '<img src="' . e(asset($relativePng)) . '" alt="' . e($alt) . '" width="' . $size . '" height="' . $size . '"' . $classAttr . '>'
        . '</picture>';
}

function admin_user(): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    static $user = false;
    if ($user !== false) {
        return $user ?: null;
    }
    $stmt = db()->prepare('SELECT id, username, name, email FROM admins WHERE id = ?');
    $stmt->execute([(int) $_SESSION['admin_id']]);
    $user = $stmt->fetch() ?: null;
    if (!$user) {
        unset($_SESSION['admin_id']);
    }
    return $user;
}

function require_admin(): void
{
    if (!admin_user()) {
        redirect(web_root() . '/admin/login.php');
    }
}

function render_pagination(int $page, int $pages, string $path, array $query): void
{
    if ($pages <= 1) {
        return;
    }
    $start = max(1, $page - 2);
    $end = min($pages, $page + 2);
    echo '<nav class="mt-4" aria-label="' . e(t('blog.pagination')) . '"><ul class="pagination justify-content-center">';
    if ($page > 1) {
        $prev = $query;
        if ($page - 1 > 1) {
            $prev['page'] = $page - 1;
        } else {
            unset($prev['page']);
        }
        echo '<li class="page-item"><a class="page-link" rel="prev" href="' . e(url($path, null, $prev)) . '">' . e(t('blog.prev')) . '</a></li>';
    }
    for ($i = $start; $i <= $end; $i++) {
        $q = $query;
        if ($i > 1) {
            $q['page'] = $i;
        } else {
            unset($q['page']);
        }
        $active = $i === $page ? ' active' : '';
        $current = $i === $page ? ' aria-current="page"' : '';
        echo '<li class="page-item' . $active . '"><a class="page-link" href="' . e(url($path, null, $q)) . '"' . $current . '>' . $i . '</a></li>';
    }
    if ($page < $pages) {
        $next = $query;
        $next['page'] = $page + 1;
        echo '<li class="page-item"><a class="page-link" rel="next" href="' . e(url($path, null, $next)) . '">' . e(t('blog.next')) . '</a></li>';
    }
    echo '</ul></nav>';
}

function schema_json(): string
{
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'VeterinaryCare',
        'name' => setting('legal_name', 'en'),
        'alternateName' => setting('site_name', 'en'),
        'url' => absolute_url(url('', 'en')),
        'image' => absolute_url(asset('img/logo-cat.png')),
        'telephone' => setting('phone', 'en'),
        'email' => setting('email', 'en'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'P.O. Box 182',
            'postalCode' => '512',
            'addressLocality' => 'Al Buraymi',
            'addressCountry' => 'OM',
        ],
        'areaServed' => [
            '@type' => 'City',
            'name' => 'Al Buraymi',
        ],
        'availableLanguage' => ['English', 'Arabic'],
        'openingHours' => setting('schema_hours', 'en') ?: 'Su-Th 08:00-13:00, Su-Th 16:00-20:00',
        'slogan' => setting('slogan', 'en') . '; ' . setting('tagline', 'en'),
    ];
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
}

function placeholders_need_update(): bool
{
    $phone = setting('phone', 'en');
    $email = setting('email', 'en');
    return str_contains($phone, '0000') || str_contains($email, 'example');
}

function render_404(): never
{
    http_response_code(404);
    $pagePath = '';
    $pageQuery = [];
    $pageTitle = t('errors.404_title') . ' | ' . setting('site_name');
    $pageDescription = t('errors.404_text');
    $activeNav = '';
    require DQ_ROOT . '/includes/header.php';
    echo '<section class="section"><div class="container narrow text-center">';
    echo '<p class="eyebrow">404</p>';
    echo '<h1>' . e(t('errors.404_title')) . '</h1>';
    echo '<p class="lead-text mx-auto">' . e(t('errors.404_text')) . '</p>';
    echo '<p><a class="btn btn-brand" href="' . e(url('')) . '">' . e(t('errors.404_home')) . '</a></p>';
    echo '</div></section>';
    require DQ_ROOT . '/includes/footer.php';
    exit;
}
