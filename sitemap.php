<?php
/**
 * XML sitemap. Linked from /sitemap.xml via .htaccess.
 */
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pages = ['', 'about', 'services', 'contact', 'blog'];
$urls = [];
foreach (['en', 'ar'] as $lang) {
    foreach ($pages as $path) {
        $urls[] = absolute_url(url($path, $lang));
    }
}
$services = db()->query('SELECT slug FROM services WHERE is_active = 1')->fetchAll();
foreach ($services as $service) {
    foreach (['en', 'ar'] as $lang) {
        $urls[] = absolute_url(url('services/' . $service['slug'], $lang));
    }
}
$posts = db()->query('SELECT slug, updated_at FROM blog_posts WHERE is_published = 1')->fetchAll();
foreach ($posts as $post) {
    foreach (['en', 'ar'] as $lang) {
        $urls[] = absolute_url(url('blog/' . $post['slug'], $lang));
    }
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $loc) {
    echo '  <url><loc>' . e($loc) . '</loc></url>' . "\n";
}
echo '</urlset>';
