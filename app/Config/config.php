<?php

return [
    'db' => [
        'host'    => getenv('DB_HOST') ?: 'mysql',
        'port'    => getenv('DB_PORT') ?: '3306',
        'name'    => getenv('DB_NAME') ?: 'task_management_db',
        'user'    => getenv('DB_USER') ?: 'root',
        'pass'    => getenv('DB_PASS') ?: 'root',
        'charset' => 'utf8mb4',
    ],
];
