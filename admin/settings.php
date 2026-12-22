<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

$bilingual = [
    'site_name' => 'Site name',
    'legal_name' => 'Legal name',
    'slogan' => 'Slogan',
    'tagline' => 'Tagline',
    'hours' => 'Opening hours',
    'address' => 'Address',
    'city' => 'City line',
    'meta_description' => 'Default meta description',
];
$single = [
    'phone' => 'Phone',
    'whatsapp' => 'WhatsApp number (country code, digits)',
    'email' => 'Email',
    'emergency' => 'Emergency number',
    'facebook' => 'Facebook URL',
    'instagram' => 'Instagram URL',
    'map_query' => 'Map search (for example Al Buraymi, Oman)',
    'schema_hours' => 'Hours for search engines (for example Su-Th 08:00-13:00)',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash('admin_err', 'The form expired. Try again.');
        redirect(web_root() . '/admin/settings.php');
    }

    if (($_POST['action'] ?? '') === 'password') {
        $current = (string) ($_POST['current_password'] ?? '');
        $next = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $admin = admin_user();
        $stmt = db()->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $stmt->execute([(int) $admin['id']]);
        $hash = (string) $stmt->fetchColumn();
        if (!password_verify($current, $hash)) {
            flash('admin_err', 'The current password is not correct.');
        } elseif (strlen($next) < 10) {
            flash('admin_err', 'Use at least 10 characters for the new password.');
        } elseif (!hash_equals($next, $confirm)) {
            flash('admin_err', 'The new passwords do not match.');
        } else {
            db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($next, PASSWORD_DEFAULT), (int) $admin['id']]);
            session_regenerate_id(true);
            flash('admin_ok', 'Password updated.');
        }
        redirect(web_root() . '/admin/settings.php');
    }

    $email = trim((string) ($_POST['single']['email'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('admin_err', 'Enter a valid clinic email.');
        redirect(web_root() . '/admin/settings.php');
    }
    $upsert = db()->prepare(
        'INSERT INTO settings (setting_key, value_en, value_ar) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE value_en = VALUES(value_en), value_ar = VALUES(value_ar)'
    );
    foreach ($bilingual as $key => $label) {
        $en = trim((string) ($_POST['en'][$key] ?? ''));
        $ar = trim((string) ($_POST['ar'][$key] ?? ''));
        $upsert->execute([$key, $en, $ar]);
    }
    foreach ($single as $key => $label) {
        $value = trim((string) ($_POST['single'][$key] ?? ''));
        if (in_array($key, ['facebook', 'instagram'], true) && $value !== '' && !preg_match('#^https?://#i', $value)) {
            $value = '';
        }
        $upsert->execute([$key, $value, $value]);
    }
    flash('admin_ok', 'Settings saved.');
    redirect(web_root() . '/admin/settings.php');
}

$adminPage = 'settings';
$adminTitle = 'Settings';
require __DIR__ . '/includes/header.php';
?>
<form method="post" class="admin-card mb-4">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="settings">
    <p>Phone, WhatsApp, email, hours, and the emergency number shipped as placeholders. Replace them here. The Arabic slogan is the Slogan row.</p>
    <h2 class="h5">Shown in both languages</h2>
    <?php foreach ($bilingual as $key => $label): ?>
        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <label class="form-label" for="en-<?= e($key) ?>"><?= e($label) ?> (English)</label>
                <textarea class="form-control" id="en-<?= e($key) ?>" name="en[<?= e($key) ?>]" rows="2"><?= e(setting($key, 'en')) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="ar-<?= e($key) ?>"><?= e($label) ?> (Arabic)</label>
                <textarea class="form-control" id="ar-<?= e($key) ?>" name="ar[<?= e($key) ?>]" rows="2" dir="rtl"><?= e(setting($key, 'ar')) ?></textarea>
            </div>
        </div>
    <?php endforeach; ?>
    <h2 class="h5">Same in both languages</h2>
    <?php foreach ($single as $key => $label): ?>
        <div class="mb-3">
            <label class="form-label" for="single-<?= e($key) ?>"><?= e($label) ?></label>
            <input class="form-control" id="single-<?= e($key) ?>" name="single[<?= e($key) ?>]" value="<?= e(setting($key, 'en')) ?>">
        </div>
    <?php endforeach; ?>
    <button class="btn btn-brand" type="submit">Save settings</button>
</form>

<form method="post" class="admin-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="password">
    <h2 class="h5">Change staff password</h2>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label" for="current_password">Current password</label>
            <input class="form-control" id="current_password" name="current_password" type="password" autocomplete="current-password" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="new_password">New password</label>
            <input class="form-control" id="new_password" name="new_password" type="password" autocomplete="new-password" required minlength="10">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="confirm_password">Confirm new password</label>
            <input class="form-control" id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required minlength="10">
        </div>
        <div class="col-12"><button class="btn btn-line" type="submit">Update password</button></div>
    </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
