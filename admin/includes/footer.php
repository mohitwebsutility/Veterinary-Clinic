<?php
declare(strict_types=1);
if (!defined('DQ_APP')) {
    http_response_code(403);
    exit('Forbidden');
}
?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" nonce="<?= e(csp_nonce()) ?>"></script>
<?php if (!empty($useEditor)): ?>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js" nonce="<?= e(csp_nonce()) ?>"></script>
<?php endif; ?>
<script src="<?= e(asset('js/admin.js')) ?>" nonce="<?= e(csp_nonce()) ?>"></script>
</body>
</html>
