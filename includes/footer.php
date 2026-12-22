<?php
/**
 * Footer, floating WhatsApp button, and the appointment modal.
 */
declare(strict_types=1);

if (!defined('DQ_APP')) {
    http_response_code(403);
    exit('Forbidden');
}

$footerNav = [
    'home' => ['', t('nav.home')],
    'about' => ['about', t('nav.about')],
    'services' => ['services', t('nav.services')],
    'blog' => ['blog', t('nav.blog')],
    'contact' => ['contact', t('nav.contact')],
];
$waText = setting('site_name') . ' — ';
?>
</main>
<footer class="site-footer" style="background-color: red;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="navbar-brand" href="https://dataduck.in/client-project/veterinary-clinic/en/">
                <picture><source srcset="https://dataduck.in/client-project/veterinary-clinic/assets/img/logo.webp" type="image/webp"><img src="https://dataduck.in/client-project/veterinary-clinic/assets/img/logo.png" alt="" width="56" height="56" class="brand-logo"></picture>            </a>
                <p class="footer-name"><?= e(setting('legal_name')) ?></p>
                <p><?= e(t('footer.blurb')) ?></p>
                <p class="footer-slogan"><?= e(setting('slogan')) ?> · <?= e(setting('tagline')) ?></p>
            </div>
            <div class="col-6 col-lg-2">
                <h2 class="footer-heading"><?= e(t('footer.explore')) ?></h2>
                <ul class="footer-links">
                    <?php foreach ($footerNav as $item): ?>
                        <li><a href="<?= e(url($item[0])) ?>"><?= e($item[1]) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h2 class="footer-heading">Address</h2>
                <address>
                    <?= nl2br(e(setting('address'))) ?><br>
                    <a href="<?= e(tel_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a><br>
                    <a href="tel:+96877471050">+96877471050</a><br>
                    <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
                </address>
            </div>
            <div class="col-lg-3">
                <h2 class="footer-heading"> Visiting Hours</h2>
                <p><?= e(setting('hours')) ?></p>
                <!-- <p><a class="emergency-pill" href="<?= e(tel_href(setting('emergency'))) ?>"><span class="mini-crescent" aria-hidden="true"></span> <?= e(t('nav.emergency')) ?>: <?= e(setting('emergency')) ?></a></p> -->
                
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?= date('Y') ?> <?= e(setting('legal_name')) ?>. <?= e(t('footer.rights')) ?></p>
            <a href="<?= e(web_root()) ?>/admin/login.php"><?= e(t('footer.admin')) ?></a>
        </div>
    </div>
</footer>

<a class="wa-float" href="<?= e(whatsapp_href($waText)) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(t('a11y.whatsapp')) ?>">
    <i class="bi bi-whatsapp" aria-hidden="true"></i>
</a>

<div class="modal fade" id="appointmentModal" tabindex="-1" aria-labelledby="appointmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h4" id="appointmentModalLabel"><?= e(t('appointment.title')) ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= e(t('common.close')) ?>"></button>
            </div>
            <div class="modal-body">
                <p><?= e(t('appointment.lead')) ?></p>
                <?php
                $formId = 'appointment-modal-form';
                $modalOld = $old ?? [];
                $modalErrors = $formErrors ?? [];
                $old = [];
                $formErrors = [];
                require __DIR__ . '/appointment-form.php';
                $old = $modalOld;
                $formErrors = $modalErrors;
                ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" nonce="<?= e(csp_nonce()) ?>"></script>
<script src="<?= e(asset('js/main.js')) ?>" defer nonce="<?= e(csp_nonce()) ?>"></script>
</body>
</html>
