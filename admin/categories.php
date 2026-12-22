<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

$tables = [
    'service' => [
        'table' => 'service_categories',
        'child' => 'services',
        'label' => 'Service groups',
        'has_description' => true,
    ],
    'blog' => [
        'table' => 'blog_categories',
        'child' => 'blog_posts',
        'label' => 'Blog topics',
        'has_description' => false,
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kind = (string) ($_POST['kind'] ?? '');
    if (!isset($tables[$kind]) || !csrf_check($_POST['csrf_token'] ?? null)) {
        flash('admin_err', 'The form expired. Try again.');
        redirect(web_root() . '/admin/categories.php');
    }
    $meta = $tables[$kind];
    $table = $meta['table'];
    $action = (string) ($_POST['action'] ?? 'save');
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete') {
        $countStmt = db()->prepare("SELECT COUNT(*) FROM {$meta['child']} WHERE category_id = ?");
        $countStmt->execute([$id]);
        if ((int) $countStmt->fetchColumn() > 0) {
            flash('admin_err', 'That group is still used. Move or delete its items first.');
        } else {
            db()->prepare("DELETE FROM {$table} WHERE id = ?")->execute([$id]);
            flash('admin_ok', 'Category deleted.');
        }
        redirect(web_root() . '/admin/categories.php');
    }

    $nameEn = clean_text((string) ($_POST['name_en'] ?? ''), 160);
    $nameAr = clean_text((string) ($_POST['name_ar'] ?? ''), 160);
    $icon = safe_icon(clean_text((string) ($_POST['icon'] ?? ''), 64), 'bi-tag');
    $sort = (int) ($_POST['sort_order'] ?? 0);
    $slug = unique_slug($table, slugify(clean_text((string) ($_POST['slug'] ?? ''), 80) ?: $nameEn), $id ?: null);
    $descEn = clean_text((string) ($_POST['description_en'] ?? ''), 800);
    $descAr = clean_text((string) ($_POST['description_ar'] ?? ''), 800);

    if (mb_strlen($nameEn) < 2 || mb_strlen($nameAr) < 2) {
        flash('admin_err', 'Names are required in English and Arabic.');
        redirect(web_root() . '/admin/categories.php');
    }

    if ($meta['has_description']) {
        if ($id) {
            $stmt = db()->prepare("UPDATE {$table} SET slug=?, name_en=?, name_ar=?, description_en=?, description_ar=?, icon=?, sort_order=? WHERE id=?");
            $stmt->execute([$slug, $nameEn, $nameAr, $descEn, $descAr, $icon, $sort, $id]);
        } else {
            $stmt = db()->prepare("INSERT INTO {$table} (slug, name_en, name_ar, description_en, description_ar, icon, sort_order) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$slug, $nameEn, $nameAr, $descEn, $descAr, $icon, $sort]);
        }
    } elseif ($id) {
        $stmt = db()->prepare("UPDATE {$table} SET slug=?, name_en=?, name_ar=?, icon=?, sort_order=? WHERE id=?");
        $stmt->execute([$slug, $nameEn, $nameAr, $icon, $sort, $id]);
    } else {
        $stmt = db()->prepare("INSERT INTO {$table} (slug, name_en, name_ar, icon, sort_order) VALUES (?,?,?,?,?)");
        $stmt->execute([$slug, $nameEn, $nameAr, $icon, $sort]);
    }
    flash('admin_ok', 'Category saved.');
    redirect(web_root() . '/admin/categories.php');
}

$adminPage = 'categories';
$adminTitle = 'Categories';
require __DIR__ . '/includes/header.php';

foreach ($tables as $kind => $meta):
    $rows = db()->query("SELECT * FROM {$meta['table']} ORDER BY sort_order, id")->fetchAll();
?>
<section class="admin-card mb-4">
    <h2 class="h5"><?= e($meta['label']) ?></h2>
    <?php foreach ($rows as $row): ?>
        <form class="border-top pt-3 mt-3" method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="kind" value="<?= e($kind) ?>">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
            <div class="row g-2 align-items-end">
                <div class="col-md-3"><label class="form-label">English</label><input class="form-control" name="name_en" required value="<?= e($row['name_en']) ?>"></div>
                <div class="col-md-3"><label class="form-label">Arabic</label><input class="form-control" name="name_ar" required dir="rtl" value="<?= e($row['name_ar']) ?>"></div>
                <div class="col-md-2"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e($row['slug']) ?>"></div>
                <div class="col-md-2"><label class="form-label">Icon</label><input class="form-control" name="icon" value="<?= e($row['icon']) ?>"></div>
                <div class="col-md-1"><label class="form-label">Order</label><input class="form-control" name="sort_order" type="number" value="<?= (int) $row['sort_order'] ?>"></div>
                <div class="col-md-1"><button class="btn btn-brand" type="submit">Save</button></div>
                <?php if ($meta['has_description']): ?>
                    <div class="col-md-6"><label class="form-label">Description (English)</label><textarea class="form-control" name="description_en"><?= e((string) $row['description_en']) ?></textarea></div>
                    <div class="col-md-6"><label class="form-label">Description (Arabic)</label><textarea class="form-control" name="description_ar" dir="rtl"><?= e((string) $row['description_ar']) ?></textarea></div>
                <?php endif; ?>
            </div>
        </form>
        <form method="post" class="mt-1" data-confirm="Delete this category?">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="kind" value="<?= e($kind) ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
            <button class="btn btn-link text-danger p-0" type="submit">Delete</button>
        </form>
    <?php endforeach; ?>

    <h3 class="h6 mt-4">Add a <?= e(strtolower($meta['label'])) ?> item</h3>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="kind" value="<?= e($kind) ?>">
        <input type="hidden" name="action" value="save">
        <div class="row g-2">
            <div class="col-md-3"><input class="form-control" name="name_en" placeholder="English name" required></div>
            <div class="col-md-3"><input class="form-control" name="name_ar" placeholder="الاسم بالعربية" dir="rtl" required></div>
            <div class="col-md-2"><input class="form-control" name="slug" placeholder="slug"></div>
            <div class="col-md-2"><input class="form-control" name="icon" placeholder="bi-tag"></div>
            <div class="col-md-1"><input class="form-control" name="sort_order" type="number" value="0"></div>
            <div class="col-md-1"><button class="btn btn-brand" type="submit">Add</button></div>
        </div>
    </form>
</section>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
