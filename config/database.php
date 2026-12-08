<?php

declare(strict_types=1);

$local = __DIR__ . '/local.php';

if (is_file($local)) {
    return require $local;
}

return [
    'host' => getenv('IMPRENTA_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('IMPRENTA_DB_PORT') ?: '3306',
    'database' => getenv('IMPRENTA_DB_NAME') ?: 'JPC_CASO09',
    'user' => getenv('IMPRENTA_DB_USER') ?: 'imprenta_app',
    'password' => getenv('IMPRENTA_DB_PASSWORD') ?: '',
];
