<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash('admin_err', 'The form expired. Try again.');
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = db()->prepare('SELECT image FROM blog_posts WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            db()->prepare('DELETE FROM blog_posts WHERE id = ?')->execute([$id]);
            delete_upload($row['image'] ?? null);
            flash('admin_ok', 'Note deleted.');
        }
    }
    redirect(web_root() . '/admin/blog.php');
}

$adminPage = 'blog';
$adminTitle = 'Blog';
$rows = db()->query(
    'SELECT p.id, p.title_en, p.title_ar, p.is_published, p.published_at, c.name_en AS category_name
     FROM blog_posts p JOIN blog_categories c ON c.id = p.category_id
     ORDER BY p.published_at DESC, p.id DESC'
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<p><a class="btn btn-brand" href="<?= e(web_root()) ?>/admin/post-form.php">Add note</a></p>
<div class="admin-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>English</th><th>Arabic</th><th>Topic</th><th>Published</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['title_en']) ?></td>
                    <td dir="rtl"><?= e($row['title_ar']) ?></td>
                    <td><?= e($row['category_name']) ?></td>
                    <td><?= $row['is_published'] ? e((string) $row['published_at']) : 'Draft' ?></td>
                    <td class="text-nowrap">
                        <a href="<?= e(web_root()) ?>/admin/post-form.php?id=<?= (int) $row['id'] ?>">Edit</a>
                        <form class="d-inline" method="post" data-confirm="Delete this note?">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <button class="btn btn-link text-danger p-0" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
