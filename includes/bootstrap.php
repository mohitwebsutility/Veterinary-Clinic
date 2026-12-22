<?php
/**
 * Bootstraps every public and admin request: session, config, helpers, language.
 */
declare(strict_types=1);

if (!defined('DQ_APP')) {
    define('DQ_APP', true);
}
define('DQ_ROOT', dirname(__DIR__));

$GLOBALS['dq_config'] = require DQ_ROOT . '/config/config.php';

date_default_timezone_set($GLOBALS['dq_config']['timezone'] ?? 'Asia/Muscat');

if (!empty($GLOBALS['dq_config']['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}
ini_set('log_errors', '1');

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('dqtest_session');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require DQ_ROOT . '/includes/functions.php';
require DQ_ROOT . '/includes/db.php';
require DQ_ROOT . '/includes/lang.php';

send_security_headers();
init_language();
