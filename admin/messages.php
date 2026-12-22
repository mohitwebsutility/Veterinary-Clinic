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
            db()->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([$id]);
            flash('admin_ok', 'Message deleted.');
        } elseif (in_array($_POST['status'] ?? '', $allowed, true)) {
            db()->prepare('UPDATE contact_messages SET status = ? WHERE id = ?')->execute([$_POST['status'], $id]);
            flash('admin_ok', 'Status updated.');
        }
    }
    redirect(web_root() . '/admin/messages.php');
}

$adminPage = 'messages';
$adminTitle = 'Messages';
$rows = db()->query('SELECT * FROM contact_messages ORDER BY id DESC LIMIT 100')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
    <?php if (!$rows): ?><p class="mb-0">No messages yet.</p><?php endif; ?>
    <?php foreach ($rows as $row): ?>
        <article class="border-bottom py-3">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <strong><?= e($row['name']) ?></strong>
                <span class="badge text-bg-light"><?= e($row['status']) ?></span>
            </div>
            <p class="mb-1 small-note"><?= e($row['created_at']) ?> · <?= e($row['lang']) ?> · <?= e($row['animal_type']) ?></p>
            <p class="mb-1"><a href="<?= e(tel_href($row['phone'])) ?>"><?= e($row['phone']) ?></a> · <a href="mailto:<?= e($row['email']) ?>"><?= e($row['email']) ?></a></p>
            <p><?= nl2br(e($row['message'])) ?></p>
            <form method="post" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <label class="visually-hidden" for="status-<?= (int) $row['id'] ?>">Status</label>
                <select class="form-select" style="max-width: 12rem" id="status-<?= (int) $row['id'] ?>" name="status">
                    <?php foreach ($allowed as $status): ?>
                        <option value="<?= e($status) ?>" <?= $row['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-brand" type="submit" name="action" value="status">Update</button>
                <button class="btn btn-line" type="submit" name="action" value="delete" data-confirm="Delete this message?">Delete</button>
            </form>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
