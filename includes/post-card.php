<?php
/**
 * Blog card. Expects $post with localized fields and cat_* aliases.
 */
declare(strict_types=1);

if (!defined('DQ_APP')) {
    http_response_code(403);
    exit('Forbidden');
}

$catSlug = preg_replace('/[^a-z0-9-]/', '', (string) ($post['cat_slug'] ?? 'clinic-news')) ?? 'clinic-news';
$icon = safe_icon((string) ($post['cat_icon'] ?? ''), 'bi-journal-text');
?>
<article class="soft-card post-card">
    <a class="post-thumb thumb-<?= e($catSlug) ?>" href="<?= e(url('blog/' . $post['slug'])) ?>" tabindex="-1" aria-hidden="true">
        <?php if (!empty($post['image'])): ?>
            <img src="<?= e(asset('img/' . $post['image'])) ?>" alt="" loading="lazy" width="640" height="400">
        <?php else: ?>
            <i class="bi <?= e($icon) ?>"></i>
        <?php endif; ?>
    </a>
    <p class="post-meta">
        <?= e(localized([
            'name_en' => $post['cat_name_en'] ?? '',
            'name_ar' => $post['cat_name_ar'] ?? '',
        ], 'name')) ?>
        · <?= e(format_date($post['published_at'] ?? $post['created_at'] ?? null)) ?>
    </p>
    <h3><a href="<?= e(url('blog/' . $post['slug'])) ?>"><?= e(localized($post, 'title')) ?></a></h3>
    <p><?= e(localized($post, 'excerpt')) ?></p>
    <a class="read-more" href="<?= e(url('blog/' . $post['slug'])) ?>"><?= e(t('blog.read')) ?> <i class="bi bi-arrow-right mirror-rtl" aria-hidden="true"></i></a>
</article>
