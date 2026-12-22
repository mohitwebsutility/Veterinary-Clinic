<?php
/**
 * Staff layout. Always English and left to right.
 */
declare(strict_types=1);

if (!defined('DQ_APP')) {
    http_response_code(403);
    exit('Forbidden');
}

require_admin();
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$adminPage = $adminPage ?? '';
$adminTitle = $adminTitle ?? 'Staff area';
$user = admin_user();
$newMessages = (int) db()->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'")->fetchColumn();
$newAppointments = (int) db()->query("SELECT COUNT(*) FROM appointments WHERE status = 'new'")->fetchColumn();
$ok = flash('admin_ok');
$err = flash('admin_err');
$links = [
    'dashboard' => ['Dashboard', '/admin/index.php', 'bi-speedometer2'],
    'services' => ['Services', '/admin/services.php', 'bi-clipboard2-pulse'],
    'blog' => ['Blog', '/admin/blog.php', 'bi-journal-text'],
    'categories' => ['Categories', '/admin/categories.php', 'bi-tags'],
    'messages' => ['Messages', '/admin/messages.php', 'bi-envelope'],
    'appointments' => ['Appointments', '/admin/appointments.php', 'bi-calendar2-heart'],
    'settings' => ['Settings', '/admin/settings.php', 'bi-gear'],
];
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($adminTitle) ?> · DQTEST staff</title>
    <link rel="icon" href="<?= e(asset('img/logo-cat-64.png')) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?php if (!empty($useEditor)): ?>
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <?php endif; ?>
    <link href="<?= e(asset('css/style.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/admin.css')) ?>" rel="stylesheet">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-side">
        <a class="admin-brand" href="<?= e(web_root()) ?>/admin/index.php">
            <img src="<?= e(asset('img/logo-cat.webp')) ?>" alt="" width="48" height="48">
            <span>DQTEST staff</span>
        </a>
        <nav class="admin-nav" aria-label="Staff">
            <?php foreach ($links as $key => [$label, $href, $icon]): ?>
                <a class="<?= $adminPage === $key ? 'active' : '' ?>" href="<?= e(web_root() . $href) ?>">
                    <span><i class="bi <?= e($icon) ?>" aria-hidden="true"></i> <?= e($label) ?></span>
                    <?php if ($key === 'messages' && $newMessages): ?><span class="badge"><?= $newMessages ?></span><?php endif; ?>
                    <?php if ($key === 'appointments' && $newAppointments): ?><span class="badge"><?= $newAppointments ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
            <a href="<?= e(url('', 'en')) ?>" target="_blank" rel="noopener noreferrer"><span><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> View site</span></a>
            <form method="post" action="<?= e(web_root()) ?>/admin/logout.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <button type="submit"><span><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Log out</span></button>
            </form>
        </nav>
    </aside>
    <div class="admin-main">
        <div class="admin-top">
            <h1 class="h3 mb-0"><?= e($adminTitle) ?></h1>
            <span><?= e($user['name'] ?? '') ?></span>
        </div>
        <?php if (placeholders_need_update() && $adminPage === 'dashboard'): ?>
            <div class="alert alert-warning">Phone, WhatsApp, email, hours, and the emergency number are still placeholders. Update them in Settings before the clinic goes live. The Arabic slogan can be edited there too.</div>
        <?php endif; ?>
        <?php if ($ok): ?><div class="alert alert-success" role="status"><?= e($ok) ?></div><?php endif; ?>
        <?php if ($err): ?><div class="alert alert-danger" role="alert"><?= e($err) ?></div><?php endif; ?>
