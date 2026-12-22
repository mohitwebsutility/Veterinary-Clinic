<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

http_response_code(404);
$pagePath = '';
$pageTitle = t('errors.404_title') . ' | ' . setting('site_name');
$pageDescription = t('errors.404_text');
$activeNav = '';

require __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container narrow text-center">
        <p class="eyebrow">404</p>
        <h1><?= e(t('errors.404_title')) ?></h1>
        <p class="lead-text mx-auto"><?= e(t('errors.404_text')) ?></p>
        <p>
            <a class="btn btn-brand" href="<?= e(url('')) ?>"><?= e(t('errors.404_home')) ?></a>
            <a class="btn btn-line" href="<?= e(url('services')) ?>"><?= e(t('nav.services')) ?></a>
        </p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
