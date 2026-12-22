<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$row = [
    'category_id' => 0, 'slug' => '', 'title_en' => '', 'title_ar' => '',
    'summary_en' => '', 'summary_ar' => '', 'content_en' => '', 'content_ar' => '',
    'icon' => 'bi-heart-pulse', 'image' => '', 'sort_order' => 0, 'is_active' => 1,
];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM services WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        flash('admin_err', 'That service was not found.');
        redirect(web_root() . '/admin/services.php');
    }
    $row = $found;
}

$categories = db()->query('SELECT id, name_en FROM service_categories ORDER BY sort_order, id')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash('admin_err', 'The form expired. Try again.');
        redirect(web_root() . '/admin/service-form.php' . ($id ? '?id=' . $id : ''));
    }
    $row['category_id'] = (int) ($_POST['category_id'] ?? 0);
    $row['title_en'] = clean_text((string) ($_POST['title_en'] ?? ''), 200);
    $row['title_ar'] = clean_text((string) ($_POST['title_ar'] ?? ''), 200);
    $row['summary_en'] = clean_text((string) ($_POST['summary_en'] ?? ''), 500);
    $row['summary_ar'] = clean_text((string) ($_POST['summary_ar'] ?? ''), 500);
    $row['content_en'] = trim((string) ($_POST['content_en'] ?? ''));
    $row['content_ar'] = trim((string) ($_POST['content_ar'] ?? ''));
    $row['icon'] = safe_icon(clean_text((string) ($_POST['icon'] ?? ''), 64));
    $row['sort_order'] = (int) ($_POST['sort_order'] ?? 0);
    $row['is_active'] = isset($_POST['is_active']) ? 1 : 0;
    $slugInput = clean_text((string) ($_POST['slug'] ?? ''), 140);
    $row['slug'] = unique_slug('services', slugify($slugInput !== '' ? $slugInput : $row['title_en']), $id ?: null);

    $errors = [];
    $validCategory = false;
    foreach ($categories as $category) {
        if ((int) $category['id'] === (int) $row['category_id']) {
            $validCategory = true;
        }
    }
    if (!$validCategory) {
        $errors[] = 'Choose a category.';
    }
    if (mb_strlen($row['title_en']) < 2 || mb_strlen($row['title_ar']) < 2) {
        $errors[] = 'Titles are required in English and Arabic.';
    }
    if (mb_strlen($row['summary_en']) < 10 || mb_strlen($row['summary_ar']) < 10) {
        $errors[] = 'Write a short summary in both languages.';
    }
    if (mb_strlen(trim(strip_tags($row['content_en']))) < 20 || mb_strlen(trim(strip_tags($row['content_ar']))) < 20) {
        $errors[] = 'Write the full description in both languages.';
    }

    $image = (string) ($row['image'] ?? '');
    if (!empty($_POST['remove_image'])) {
        delete_upload($image);
        $image = '';
    }
    if (!empty($_FILES['image']['name'])) {
        try {
            $newImage = save_upload($_FILES['image']);
            delete_upload($image);
            $image = $newImage;
        } catch (RuntimeException $ex) {
            $errors[] = upload_error_message($ex->getMessage());
        }
    }

    if ($errors) {
        flash('admin_err', implode(' ', $errors));
    } else {
        if ($id) {
            $stmt = db()->prepare(
                'UPDATE services SET category_id=?, slug=?, title_en=?, title_ar=?, summary_en=?, summary_ar=?, content_en=?, content_ar=?, icon=?, image=?, sort_order=?, is_active=? WHERE id=?'
            );
            $stmt->execute([$row['category_id'], $row['slug'], $row['title_en'], $row['title_ar'], $row['summary_en'], $row['summary_ar'], $row['content_en'], $row['content_ar'], $row['icon'], $image !== '' ? $image : null, $row['sort_order'], $row['is_active'], $id]);
        } else {
            $stmt = db()->prepare(
                'INSERT INTO services (category_id, slug, title_en, title_ar, summary_en, summary_ar, content_en, content_ar, icon, image, sort_order, is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)'
            );
            $stmt->execute([$row['category_id'], $row['slug'], $row['title_en'], $row['title_ar'], $row['summary_en'], $row['summary_ar'], $row['content_en'], $row['content_ar'], $row['icon'], $image !== '' ? $image : null, $row['sort_order'], $row['is_active']]);
        }
        flash('admin_ok', 'Service saved.');
        redirect(web_root() . '/admin/services.php');
    }
    $row['image'] = $image;
}

$useEditor = true;
$adminPage = 'services';
$adminTitle = $id ? 'Edit service' : 'Add service';
require __DIR__ . '/includes/header.php';
?>
<form class="admin-card" method="post" enctype="multipart/form-data" action="<?= e(web_root()) ?>/admin/service-form.php<?= $id ? '?id=' . $id : '' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="title_en">Title (English)</label>
            <input class="form-control" id="title_en" name="title_en" required maxlength="200" value="<?= e($row['title_en']) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="title_ar">Title (Arabic)</label>
            <input class="form-control" id="title_ar" name="title_ar" required maxlength="200" dir="rtl" value="<?= e($row['title_ar']) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="category_id">Category</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (int) $row['category_id'] === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name_en']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="slug">Slug</label>
            <input class="form-control" id="slug" name="slug" maxlength="140" value="<?= e((string) $row['slug']) ?>" placeholder="Filled from the English title if empty">
        </div>
        <div class="col-md-2">
            <label class="form-label" for="sort_order">Order</label>
            <input class="form-control" id="sort_order" name="sort_order" type="number" value="<?= (int) $row['sort_order'] ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label" for="icon">Icon</label>
            <input class="form-control" id="icon" name="icon" value="<?= e((string) $row['icon']) ?>" placeholder="bi-heart-pulse">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="summary_en">Summary (English)</label>
            <textarea class="form-control" id="summary_en" name="summary_en" required maxlength="500"><?= e($row['summary_en']) ?></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="summary_ar">Summary (Arabic)</label>
            <textarea class="form-control" id="summary_ar" name="summary_ar" required maxlength="500" dir="rtl"><?= e($row['summary_ar']) ?></textarea>
        </div>
        <div class="col-md-6">
            <p class="editor-label">Description (English)</p>
            <textarea id="content_en" name="content_en" hidden><?= e((string) $row['content_en']) ?></textarea>
            <div data-editor="content_en"></div>
        </div>
        <div class="col-md-6">
            <p class="editor-label">Description (Arabic)</p>
            <textarea id="content_ar" name="content_ar" hidden><?= e((string) $row['content_ar']) ?></textarea>
            <div data-editor="content_ar" dir="rtl"></div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="image">Image (JPG, PNG, WEBP, GIF, max 2 MB)</label>
            <input class="form-control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp,image/gif">
            <?php if (!empty($row['image'])): ?>
                <p class="mt-2"><img src="<?= e(asset('img/' . $row['image'])) ?>" alt="" width="160" style="border-radius:.6rem"></p>
                <label><input type="checkbox" name="remove_image" value="1"> Remove current image</label>
            <?php endif; ?>
        </div>
        <div class="col-md-6 d-flex align-items-center">
            <label class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" <?= !empty($row['is_active']) ? 'checked' : '' ?>>
                Visible on the website
            </label>
        </div>
        <div class="col-12">
            <button class="btn btn-brand" type="submit">Save service</button>
            <a class="btn btn-line" href="<?= e(web_root()) ?>/admin/services.php">Cancel</a>
        </div>
    </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
