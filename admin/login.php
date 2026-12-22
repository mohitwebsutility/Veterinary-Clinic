<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';
header('X-Robots-Tag: noindex, nofollow');

if (admin_user()) {
    redirect(web_root() . '/admin/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        $error = 'This form expired. Refresh the page and try again.';
    } elseif (!rate_limit_ok('admin-login', 8, 900)) {
        $error = 'Too many attempts. Please wait a few minutes.';
    } else {
        $username = clean_text((string) ($_POST['username'] ?? ''), 64);
        $password = (string) ($_POST['password'] ?? '');
        $stmt = db()->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, (string) $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            db()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?')->execute([(int) $admin['id']]);
            redirect(web_root() . '/admin/index.php');
        }
        $error = 'Those details do not match.';
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Staff login · DQTEST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/style.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/admin.css')) ?>" rel="stylesheet">
</head>
<body class="admin-body">
<main class="container" style="max-width: 28rem; padding-top: 8vh;">
    <div class="admin-card">
        <div class="text-center mb-3">
            <img src="<?= e(asset('img/logo-cat.webp')) ?>" alt="" width="72" height="72" style="border-radius:1rem">
            <h1 class="h3 mt-3">Staff login</h1>
            <p class="text-secondary mb-0">Veterinary Clinic – DQTEST</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="<?= e(web_root()) ?>/admin/login.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" id="username" name="username" required autocomplete="username" autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <button class="btn btn-brand w-100" type="submit">Log in</button>
        </form>
    </div>
</main>
</body>
</html>
