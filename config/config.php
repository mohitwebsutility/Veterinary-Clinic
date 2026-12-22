<?php
declare(strict_types=1);

return [
    'debug'     => false,
    'timezone'  => 'Asia/Muscat',
    'base_path' => 'https://dataduck.in/client-project/veterinary-clinic/',

    'db' => [
        'host'    => '127.0.0.1',
        'port'    => '3306',
        'name'    => 'u184721437_veterinarY',
        'user'    => 'u184721437_veterinarY',
        'pass'    => '7otdGSG9S?',
        'charset' => 'utf8mb4',
    ],

    'mail' => [
        'to'        => '',
        'from'      => 'noreply@localhost',
        'from_name' => 'Veterinary Clinic – DQTEST',
    ],

    'upload_max_bytes' => 2 * 1024 * 1024,
];