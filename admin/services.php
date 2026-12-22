<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash('admin_err', 'The form expired. Try again.');
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = db()->prepare('SELECT image FROM services WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            db()->prepare('DELETE FROM services WHERE id = ?')->execute([$id]);
            delete_upload($row['image'] ?? null);
            flash('admin_ok', 'Service deleted.');
        }
    }
    redirect(web_root() . '/admin/services.php');
}

$adminPage = 'services';
$adminTitle = 'Services';
$rows = db()->query(
    'SELECT s.*, c.name_en AS category_name FROM services s
     JOIN service_categories c ON c.id = s.category_id
     ORDER BY c.sort_order, s.sort_order, s.id'
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<p><a class="btn btn-brand" href="<?= e(web_root()) ?>/admin/service-form.php">Add service</a></p>
<div class="admin-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>English</th><th>Arabic</th><th>Category</th><th>Visible</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['title_en']) ?></td>
                    <td dir="rtl"><?= e($row['title_ar']) ?></td>
                    <td><?= e($row['category_name']) ?></td>
                    <td><?= $row['is_active'] ? 'Yes' : 'No' ?></td>
                    <td class="text-nowrap">
                        <a href="<?= e(web_root()) ?>/admin/service-form.php?id=<?= (int) $row['id'] ?>">Edit</a>
                        <form class="d-inline" method="post" data-confirm="Delete this service?">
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
