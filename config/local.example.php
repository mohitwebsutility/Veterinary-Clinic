<?php
/**
 * Copy to config/local.php to override config.php on this machine.
 * config/local.php is ignored by git.
 */
declare(strict_types=1);

return [
    'debug' => false,
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'veterinary_db',
        'user' => 'root',
        'pass' => '',
    ],
    'mail' => [
        'to' => '',
        'from' => 'noreply@your-domain.example',
    ],
];
