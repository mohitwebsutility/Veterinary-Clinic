<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

$adminPage = 'dashboard';
$adminTitle = 'Dashboard';
$counts = [
    'Services' => (int) db()->query('SELECT COUNT(*) FROM services')->fetchColumn(),
    'Published notes' => (int) db()->query('SELECT COUNT(*) FROM blog_posts WHERE is_published = 1')->fetchColumn(),
    'New messages' => (int) db()->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'")->fetchColumn(),
    'New appointments' => (int) db()->query("SELECT COUNT(*) FROM appointments WHERE status = 'new'")->fetchColumn(),
];
$messages = db()->query('SELECT id, name, animal_type, status, created_at FROM contact_messages ORDER BY id DESC LIMIT 5')->fetchAll();
$appointments = db()->query('SELECT id, owner_name, animal_type, preferred_date, status FROM appointments ORDER BY id DESC LIMIT 5')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="stat-grid mb-4">
    <?php foreach ($counts as $label => $count): ?>
        <article class="admin-card">
            <span><?= e($label) ?></span>
            <strong><?= $count ?></strong>
        </article>
    <?php endforeach; ?>
</div>
<div class="row g-3">
    <div class="col-lg-6">
        <section class="admin-card">
            <h2 class="h5">Latest messages</h2>
            <?php if (!$messages): ?><p class="mb-0">No messages yet.</p><?php else: ?>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($messages as $row): ?>
                        <li class="mb-2"><a href="<?= e(web_root()) ?>/admin/messages.php"><?= e($row['name']) ?></a> · <?= e($row['animal_type']) ?> · <?= e($row['status']) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
    <div class="col-lg-6">
        <section class="admin-card">
            <h2 class="h5">Latest appointment requests</h2>
            <?php if (!$appointments): ?><p class="mb-0">No requests yet.</p><?php else: ?>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($appointments as $row): ?>
                        <li class="mb-2"><a href="<?= e(web_root()) ?>/admin/appointments.php"><?= e($row['owner_name']) ?></a> · <?= e($row['animal_type']) ?> · <?= e($row['preferred_date']) ?> · <?= e($row['status']) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
