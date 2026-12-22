<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

$allowed = ['new', 'confirmed', 'done'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash('admin_err', 'The form expired. Try again.');
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        if (($_POST['action'] ?? '') === 'delete') {
            db()->prepare('DELETE FROM appointments WHERE id = ?')->execute([$id]);
            flash('admin_ok', 'Request deleted.');
        } elseif (in_array($_POST['status'] ?? '', $allowed, true)) {
            db()->prepare('UPDATE appointments SET status = ? WHERE id = ?')->execute([$_POST['status'], $id]);
            flash('admin_ok', 'Status updated.');
        }
    }
    redirect(web_root() . '/admin/appointments.php');
}

$adminPage = 'appointments';
$adminTitle = 'Appointments';
$rows = db()->query('SELECT * FROM appointments ORDER BY preferred_date ASC, id DESC LIMIT 150')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
    <?php if (!$rows): ?><p class="mb-0">No appointment requests yet.</p><?php endif; ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>When</th><th>Owner</th><th>Phone</th><th>Animal</th><th>Service</th><th>Notes</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['preferred_date']) ?><br><span class="small-note"><?= e($row['created_at']) ?></span></td>
                    <td><?= e($row['owner_name']) ?></td>
                    <td><a href="<?= e(tel_href($row['phone'])) ?>"><?= e($row['phone']) ?></a></td>
                    <td><?= e($row['animal_type']) ?></td>
                    <td><?= e($row['service_label']) ?></td>
                    <td><?= e((string) $row['notes']) ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <select class="form-select mb-1" name="status" aria-label="Status for <?= e($row['owner_name']) ?>">
                                <?php foreach ($allowed as $status): ?>
                                    <option value="<?= e($status) ?>" <?= $row['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-brand btn-sm" type="submit" name="action" value="status">Save</button>
                            <button class="btn btn-link text-danger btn-sm" type="submit" name="action" value="delete" data-confirm="Delete this request?">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
