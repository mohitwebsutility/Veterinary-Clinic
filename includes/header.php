<?php
/**
 * Public document head and sticky navigation.
 *
 * Set before including:
 *   $pageTitle, $pageDescription, $pagePath, $pageQuery, $activeNav, $ogType
 */
declare(strict_types=1);

if (!defined('DQ_APP')) {
    http_response_code(403);
    exit('Forbidden');
}

$pageTitle = $pageTitle ?? setting('site_name');
$pageDescription = $pageDescription ?? setting('meta_description');
$pagePath = $pagePath ?? '';
$pageQuery = $pageQuery ?? [];
$activeNav = $activeNav ?? '';
$ogType = $ogType ?? 'website';
$canonical = absolute_url(url($pagePath, current_lang(), $pageQuery));
$hrefEn = absolute_url(url($pagePath, 'en', $pageQuery));
$hrefAr = absolute_url(url($pagePath, 'ar', $pageQuery));
$locale = current_lang() === 'ar' ? 'ar_OM' : 'en_US';
$bootstrapCss = is_rtl()
    ? 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css'
    : 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
$navItems = [
    'home' => ['path' => '', 'label' => t('nav.home'), 'icon' => 'bi-house'],
    'about' => ['path' => 'about', 'label' => t('nav.about'), 'icon' => 'bi-heart'],
    'services' => ['path' => 'services', 'label' => t('nav.services'), 'icon' => 'bi-clipboard2-pulse'],
    'blog' => ['path' => 'blog', 'label' => t('nav.blog'), 'icon' => 'bi-journal-text'],
    'contact' => ['path' => 'contact', 'label' => t('nav.contact'), 'icon' => 'bi-telephone'],
];
?>
<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>" dir="<?= is_rtl() ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <link rel="alternate" hreflang="en" href="<?= e($hrefEn) ?>">
    <link rel="alternate" hreflang="ar" href="<?= e($hrefAr) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e($hrefEn) ?>">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:site_name" content="<?= e(setting('site_name', 'en')) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e(absolute_url(asset('img/logo-cat.png'))) ?>">
    <meta property="og:locale" content="<?= e($locale) ?>">
    <meta property="og:locale:alternate" content="<?= current_lang() === 'ar' ? 'en_US' : 'ar_OM' ?>">
    <meta name="twitter:card" content="summary">
    <link rel="icon" type="image/png" href="<?= e(asset('img/logo-cat-64.png')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('img/logo-cat.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= e($bootstrapCss) ?>" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
<link href="<?= e(asset('css/style.css')) ?>?v=<?= time() ?>" rel="stylesheet">

    <script type="application/ld+json" nonce="<?= e(csp_nonce()) ?>"><?= schema_json() ?></script>
    <style>
        .brand-logo,
        .navbar-brand picture {
            width: 156px;
            height: 56px;
            flex: none;
        }
    </style>
</head>
<body class="site">
<a class="skip-link" href="#main"><?= e(t('nav.skip')) ?></a>
<header class="site-header">
    <div class="utility-bar">
        <div class="container utility-inner">
            <p class="utility-hours">
                <i class="bi bi-clock" aria-hidden="true"></i>
                <span><?= e(setting('hours')) ?></span>
            </p>
            <span class="emergency-pill">
                <a href="<?= e(tel_href(setting('emergency'))) ?>"><?= e(setting('emergency')) ?></a>,
                <a href="tel:+96877471050">+96877471050</a>
            </span>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg main-nav" aria-label="<?= e(t('nav.primary')) ?>">
        <div class="container">
            <a class="navbar-brand" href="<?= e(url('')) ?>">
                <?= picture('img/logo.png', '', 56, 'brand-logo') ?>
            </a>
            <div class="header-actions d-lg-none">
                <div class="lang-switch" role="group" aria-label="<?= e(t('nav.language')) ?>">
                    <a href="<?= e(url($pagePath, 'en', $pageQuery)) ?>" hreflang="en" lang="en" <?= current_lang() === 'en' ? 'aria-current="true"' : '' ?> class="<?= current_lang() === 'en' ? 'is-active' : '' ?>">EN</a>
                    <a href="<?= e(url($pagePath, 'ar', $pageQuery)) ?>" hreflang="ar" lang="ar" <?= current_lang() === 'ar' ? 'aria-current="true"' : '' ?> class="<?= current_lang() === 'ar' ? 'is-active' : '' ?>">عر</a>
                </div>
                <a class="btn btn-brand book-compact" href="<?= e(url('contact')) ?>#appointment" data-bs-toggle="modal" data-bs-target="#appointmentModal" aria-label="<?= e(t('nav.book')) ?>">
                    <i class="bi bi-calendar2-heart" aria-hidden="true"></i>
                </a>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primaryNav" aria-controls="primaryNav" aria-expanded="false" aria-label="<?= e(t('nav.menu')) ?>">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="primaryNav">
                <ul class="navbar-nav mx-lg-auto">
                    <?php foreach ($navItems as $key => $item): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $activeNav === $key ? 'active' : '' ?>" <?= $activeNav === $key ? 'aria-current="page"' : '' ?> href="<?= e(url($item['path'])) ?>">
                                <i class="bi <?= e($item['icon']) ?>" aria-hidden="true"></i>
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="nav-tools">
                    <div class="lang-switch" role="group" aria-label="<?= e(t('nav.language')) ?>">
                        <a href="<?= e(url($pagePath, 'en', $pageQuery)) ?>" hreflang="en" lang="en" <?= current_lang() === 'en' ? 'aria-current="true"' : '' ?> class="<?= current_lang() === 'en' ? 'is-active' : '' ?>">EN</a>
                        <a href="<?= e(url($pagePath, 'ar', $pageQuery)) ?>" hreflang="ar" lang="ar" <?= current_lang() === 'ar' ? 'aria-current="true"' : '' ?> class="<?= current_lang() === 'ar' ? 'is-active' : '' ?>">العربية</a>
                    </div>
                    <a class="btn btn-brand" href="<?= e(url('contact')) ?>#appointment" data-bs-toggle="modal" data-bs-target="#appointmentModal">
                        <i class="bi bi-calendar2-heart" aria-hidden="true"></i>
                        <?= e(t('nav.book')) ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
<main id="main">
