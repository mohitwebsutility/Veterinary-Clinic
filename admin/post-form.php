<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$row = [
    'category_id' => 0, 'slug' => '', 'title_en' => '', 'title_ar' => '',
    'excerpt_en' => '', 'excerpt_ar' => '', 'content_en' => '', 'content_ar' => '',
    'image' => '', 'author' => 'DQTEST Clinic', 'is_published' => 0,
    'published_at' => date('Y-m-d\TH:i'),
];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM blog_posts WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        flash('admin_err', 'That note was not found.');
        redirect(web_root() . '/admin/blog.php');
    }
    $row = $found;
    if (!empty($row['published_at'])) {
        $row['published_at'] = date('Y-m-d\TH:i', strtotime((string) $row['published_at']));
    }
}

$categories = db()->query('SELECT id, name_en FROM blog_categories ORDER BY sort_order, id')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash('admin_err', 'The form expired. Try again.');
        redirect(web_root() . '/admin/post-form.php' . ($id ? '?id=' . $id : ''));
    }
    $row['category_id'] = (int) ($_POST['category_id'] ?? 0);
    $row['title_en'] = clean_text((string) ($_POST['title_en'] ?? ''), 220);
    $row['title_ar'] = clean_text((string) ($_POST['title_ar'] ?? ''), 220);
    $row['excerpt_en'] = clean_text((string) ($_POST['excerpt_en'] ?? ''), 500);
    $row['excerpt_ar'] = clean_text((string) ($_POST['excerpt_ar'] ?? ''), 500);
    $row['content_en'] = trim((string) ($_POST['content_en'] ?? ''));
    $row['content_ar'] = trim((string) ($_POST['content_ar'] ?? ''));
    $row['author'] = clean_text((string) ($_POST['author'] ?? ''), 120);
    $row['is_published'] = isset($_POST['is_published']) ? 1 : 0;
    $when = clean_text((string) ($_POST['published_at'] ?? ''), 16);
    $published = DateTime::createFromFormat('Y-m-d\TH:i', $when) ?: new DateTime();
    $slugInput = clean_text((string) ($_POST['slug'] ?? ''), 180);
    $row['slug'] = unique_slug('blog_posts', slugify($slugInput !== '' ? $slugInput : $row['title_en']), $id ?: null);

    $errors = [];
    $validCategory = false;
    foreach ($categories as $category) {
        if ((int) $category['id'] === (int) $row['category_id']) {
            $validCategory = true;
        }
    }
    if (!$validCategory) {
        $errors[] = 'Choose a topic.';
    }
    if (mb_strlen($row['title_en']) < 2 || mb_strlen($row['title_ar']) < 2) {
        $errors[] = 'Titles are required in English and Arabic.';
    }
    if (mb_strlen($row['excerpt_en']) < 10 || mb_strlen($row['excerpt_ar']) < 10) {
        $errors[] = 'Write an excerpt in both languages.';
    }
    if (mb_strlen(trim(strip_tags($row['content_en']))) < 20 || mb_strlen(trim(strip_tags($row['content_ar']))) < 20) {
        $errors[] = 'Write the note in both languages.';
    }
    if ($row['author'] === '') {
        $errors[] = 'Add an author name.';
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
        $row['published_at'] = $published->format('Y-m-d\TH:i');
        $row['image'] = $image;
    } else {
        $publishedSql = $published->format('Y-m-d H:i:s');
        $imageSql = $image !== '' ? $image : null;
        if ($id) {
            $stmt = db()->prepare(
                'UPDATE blog_posts SET category_id=?, slug=?, title_en=?, title_ar=?, excerpt_en=?, excerpt_ar=?, content_en=?, content_ar=?, image=?, author=?, is_published=?, published_at=? WHERE id=?'
            );
            $stmt->execute([$row['category_id'], $row['slug'], $row['title_en'], $row['title_ar'], $row['excerpt_en'], $row['excerpt_ar'], $row['content_en'], $row['content_ar'], $imageSql, $row['author'], $row['is_published'], $publishedSql, $id]);
        } else {
            $stmt = db()->prepare(
                'INSERT INTO blog_posts (category_id, slug, title_en, title_ar, excerpt_en, excerpt_ar, content_en, content_ar, image, author, is_published, published_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)'
            );
            $stmt->execute([$row['category_id'], $row['slug'], $row['title_en'], $row['title_ar'], $row['excerpt_en'], $row['excerpt_ar'], $row['content_en'], $row['content_ar'], $imageSql, $row['author'], $row['is_published'], $publishedSql]);
        }
        flash('admin_ok', 'Note saved.');
        redirect(web_root() . '/admin/blog.php');
    }
}

$useEditor = true;
$adminPage = 'blog';
$adminTitle = $id ? 'Edit note' : 'Add note';
require __DIR__ . '/includes/header.php';
?>
<form class="admin-card" method="post" enctype="multipart/form-data" action="<?= e(web_root()) ?>/admin/post-form.php<?= $id ? '?id=' . $id : '' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="title_en">Title (English)</label>
            <input class="form-control" id="title_en" name="title_en" required maxlength="220" value="<?= e($row['title_en']) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="title_ar">Title (Arabic)</label>
            <input class="form-control" id="title_ar" name="title_ar" required maxlength="220" dir="rtl" value="<?= e($row['title_ar']) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="category_id">Topic</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (int) $row['category_id'] === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name_en']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="slug">Slug</label>
            <input class="form-control" id="slug" name="slug" maxlength="180" value="<?= e((string) $row['slug']) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="author">Author</label>
            <input class="form-control" id="author" name="author" maxlength="120" value="<?= e((string) $row['author']) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="excerpt_en">Excerpt (English)</label>
            <textarea class="form-control" id="excerpt_en" name="excerpt_en" required maxlength="500"><?= e($row['excerpt_en']) ?></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="excerpt_ar">Excerpt (Arabic)</label>
            <textarea class="form-control" id="excerpt_ar" name="excerpt_ar" required maxlength="500" dir="rtl"><?= e($row['excerpt_ar']) ?></textarea>
        </div>
        <div class="col-md-6">
            <p class="editor-label">Note (English)</p>
            <textarea id="content_en" name="content_en" hidden><?= e((string) $row['content_en']) ?></textarea>
            <div data-editor="content_en"></div>
        </div>
        <div class="col-md-6">
            <p class="editor-label">Note (Arabic)</p>
            <textarea id="content_ar" name="content_ar" hidden><?= e((string) $row['content_ar']) ?></textarea>
            <div data-editor="content_ar" dir="rtl"></div>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="published_at">Publish date</label>
            <input class="form-control" id="published_at" name="published_at" type="datetime-local" value="<?= e((string) $row['published_at']) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="image">Image (max 2 MB)</label>
            <input class="form-control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp,image/gif">
            <?php if (!empty($row['image'])): ?>
                <p class="mt-2"><img src="<?= e(asset('img/' . $row['image'])) ?>" alt="" width="160" style="border-radius:.6rem"></p>
                <label><input type="checkbox" name="remove_image" value="1"> Remove current image</label>
            <?php endif; ?>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <label class="form-check">
                <input class="form-check-input" type="checkbox" name="is_published" value="1" <?= !empty($row['is_published']) ? 'checked' : '' ?>>
                Published
            </label>
        </div>
        <div class="col-12">
            <button class="btn btn-brand" type="submit">Save note</button>
            <a class="btn btn-line" href="<?= e(web_root()) ?>/admin/blog.php">Cancel</a>
        </div>
    </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
