<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
redirect_preferred_lang('blog');

$categorySlug = (string) ($_GET['category'] ?? '');
if ($categorySlug !== '' && !preg_match('/^[a-z0-9-]{1,80}$/', $categorySlug)) {
    $categorySlug = '';
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$categories = db()->query('SELECT * FROM blog_categories ORDER BY sort_order, id')->fetchAll();
$currentCategory = null;
foreach ($categories as $category) {
    if ($category['slug'] === $categorySlug) {
        $currentCategory = $category;
    }
}
if ($categorySlug !== '' && !$currentCategory) {
    render_404();
}

$where = 'p.is_published = 1 AND (p.published_at IS NULL OR p.published_at <= NOW())';
$params = [];
if ($currentCategory) {
    $where .= ' AND p.category_id = ?';
    $params[] = (int) $currentCategory['id'];
}
$count = db()->prepare("SELECT COUNT(*) FROM blog_posts p WHERE {$where}");
$count->execute($params);
$total = (int) $count->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
if ($page > $pages) {
    $page = $pages;
}
$offset = ($page - 1) * $perPage;

$list = db()->prepare(
    "SELECT p.*, c.slug AS cat_slug, c.name_en AS cat_name_en, c.name_ar AS cat_name_ar, c.icon AS cat_icon
     FROM blog_posts p
     JOIN blog_categories c ON c.id = p.category_id
     WHERE {$where}
     ORDER BY p.published_at DESC, p.id DESC
     LIMIT {$perPage} OFFSET {$offset}"
);
$list->execute($params);
$posts = $list->fetchAll();

$pageQuery = [];
if ($currentCategory) {
    $pageQuery['category'] = $currentCategory['slug'];
}
if ($page > 1) {
    $pageQuery['page'] = $page;
}
$pagePath = 'blog';
$pageTitle = ($currentCategory ? localized($currentCategory, 'name') . ' | ' : '') . t('meta.blog_title');
$pageDescription = t('meta.blog_desc');
$activeNav = 'blog';
$crumbCurrent = t('blog.crumb');

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <?php require __DIR__ . '/includes/crumbs.php'; ?>
        <h1><?= e(t('blog.title')) ?></h1>
        <p class="lead-text"><?= e(t('blog.lead')) ?></p>
        <div class="filter-pills" role="navigation" aria-label="<?= e(t('blog.title')) ?>">
            <a class="<?= $currentCategory ? '' : 'is-active' ?>" href="<?= e(url('blog')) ?>"><?= e(t('blog.all')) ?></a>
            <?php foreach ($categories as $category): ?>
                <a class="<?= $currentCategory && $currentCategory['id'] === $category['id'] ? 'is-active' : '' ?>" href="<?= e(url('blog', null, ['category' => $category['slug']])) ?>">
                    <?= e(localized($category, 'name')) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="section tight">
    <div class="container">
        <?php if (!$posts): ?>
            <p class="empty-state"><?= e(t('blog.empty')) ?></p>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6 col-xl-4">
                        <?php require __DIR__ . '/includes/post-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php
            $pagerQuery = $currentCategory ? ['category' => $currentCategory['slug']] : [];
            render_pagination($page, $pages, 'blog', $pagerQuery);
            ?>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>