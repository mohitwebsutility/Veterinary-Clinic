<?php
/**
 * Breadcrumb. Expects $crumbCurrent already translated, or uses $pageTitle.
 */
declare(strict_types=1);

if (!defined('DQ_APP')) {
    http_response_code(403);
    exit('Forbidden');
}

$crumbCurrent = $crumbCurrent ?? '';
?>
<nav class="crumbs" aria-label="breadcrumb">
    <a href="<?= e(url('')) ?>"><?= e(t('nav.home')) ?></a>
    <span aria-hidden="true">·</span>
    <?php if (!empty($crumbParent)): ?>
        <a href="<?= e($crumbParent[1]) ?>"><?= e($crumbParent[0]) ?></a>
        <span aria-hidden="true">·</span>
    <?php endif; ?>
    <span aria-current="page"><?= e($crumbCurrent) ?></span>
</nav>
