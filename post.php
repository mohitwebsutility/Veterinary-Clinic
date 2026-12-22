<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$slug = (string) ($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]{1,160}$/', $slug)) {
    render_404();
}
redirect_preferred_lang('blog/' . $slug);

$stmt = db()->prepare(
    'SELECT p.*, c.slug AS cat_slug, c.name_en AS cat_name_en, c.name_ar AS cat_name_ar, c.icon AS cat_icon
     FROM blog_posts p
     JOIN blog_categories c ON c.id = p.category_id
     WHERE p.slug = ? AND p.is_published = 1 AND (p.published_at IS NULL OR p.published_at <= NOW())
     LIMIT 1'
);
$stmt->execute([$slug]);
$post = $stmt->fetch();
if (!$post) {
    render_404();
}

$pagePath = 'blog/' . $post['slug'];
$pageTitle = localized($post, 'title') . ' | ' . setting('site_name');
$pageDescription = localized($post, 'excerpt');
$activeNav = 'blog';
$ogType = 'article';
$crumbCurrent = localized($post, 'title');
$crumbParent = [t('blog.crumb'), url('blog')];
$shareUrl = absolute_url(url($pagePath));
$shareTitle = localized($post, 'title');

$relatedStmt = db()->prepare(
    'SELECT p.*, c.slug AS cat_slug, c.name_en AS cat_name_en, c.name_ar AS cat_name_ar, c.icon AS cat_icon
     FROM blog_posts p
     JOIN blog_categories c ON c.id = p.category_id
     WHERE p.category_id = ? AND p.id <> ? AND p.is_published = 1 AND (p.published_at IS NULL OR p.published_at <= NOW())
     ORDER BY p.published_at DESC
     LIMIT 3'
);
$relatedStmt->execute([(int) $post['category_id'], (int) $post['id']]);
$related = $relatedStmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<article class="section">
    <div class="container narrow">
        <?php require __DIR__ . '/includes/crumbs.php'; ?>
        <p class="post-meta">
            <a href="<?= e(url('blog', null, ['category' => $post['cat_slug']])) ?>"><?= e(localized([
                'name_en' => $post['cat_name_en'],
                'name_ar' => $post['cat_name_ar'],
            ], 'name')) ?></a>
            · <?= e(format_date($post['published_at'])) ?>
            · <?= e(t('blog.by')) ?> <?= e($post['author']) ?>
        </p>
        <h1><?= e(localized($post, 'title')) ?></h1>
        <p class="lead-text"><?= e(localized($post, 'excerpt')) ?></p>
        <?php if (!empty($post['image'])): ?>
            <img class="article-hero-img" src="<?= e(asset('img/' . $post['image'])) ?>" alt="<?= e(localized($post, 'title')) ?>" width="960" height="540">
        <?php endif; ?>
        <div class="prose soft-card">
            <?= safe_html(localized($post, 'content')) ?>
        </div>
        <div class="mt-4">
            <h2 class="h3"><?= e(t('blog.share')) ?></h2>
            <div class="share-row">
                <a href="<?= e('https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($shareUrl)) ?>" target="_blank" rel="noopener noreferrer"><?= e(t('blog.share_fb')) ?></a>
                <a href="<?= e('https://twitter.com/intent/tweet?url=' . rawurlencode($shareUrl) . '&text=' . rawurlencode($shareTitle)) ?>" target="_blank" rel="noopener noreferrer"><?= e(t('blog.share_x')) ?></a>
                <a href="<?= e('https://wa.me/?text=' . rawurlencode($shareTitle . ' ' . $shareUrl)) ?>" target="_blank" rel="noopener noreferrer"><?= e(t('blog.share_wa')) ?></a>
                <button type="button" data-copy="<?= e($shareUrl) ?>" data-copied="<?= e(t('blog.copied')) ?>"><?= e(t('blog.copy')) ?></button>
            </div>
        </div>
    </div>
</article>
<?php if ($related): ?>
    <section class="section" aria-labelledby="related-title">
        <div class="container">
            <h2 id="related-title"><?= e(t('blog.related')) ?></h2>
            <div class="row g-4">
                <?php foreach ($related as $post): ?>
                    <div class="col-md-4">
                        <?php require __DIR__ . '/includes/post-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
