<?php
declare(strict_types=1);

$dni = $argv[1] ?? '';
if (!preg_match('/\A[0-9]{8}\z/', $dni)) {
    fwrite(STDERR, "Uso: php configurar.php TU_DNI_DE_8_DIGITOS\n");
    exit(2);
}

$db = $dni . '_JPC_CASO09';
$local = <<<PHP
<?php
declare(strict_types=1);

return [
    'host' => '127.0.0.1',
    'port' => getenv('IMPRENTA_DB_PORT') ?: '3306',
    'database' => '{$db}',
    'user' => 'imprenta_app',
    'password' => 'Caso09-local!',
];
PHP;

file_put_contents(__DIR__ . '/config/local.php', $local . PHP_EOL);

$template = file_get_contents(__DIR__ . '/sql/01-instalacion.template.sql');
if ($template === false) {
    fwrite(STDERR, "No se pudo leer la plantilla SQL.\n");
    exit(3);
}

$sql = str_replace('__DB_NAME__', $db, $template);
file_put_contents(__DIR__ . '/sql/01-instalacion-local.sql', $sql);

$restoreTemplate = file_get_contents(__DIR__ . '/sql/02-restaurar.template.sql');
if ($restoreTemplate === false) {
    fwrite(STDERR, "No se pudo leer la plantilla de restauracion.\n");
    exit(4);
}
$restore = str_replace('__DB_NAME__', $db, $restoreTemplate);
file_put_contents(__DIR__ . '/sql/02-restaurar-local.sql', $restore);

echo "Configuracion creada correctamente.\n";
echo "Base de datos: {$db}\n";
echo "SQL generado: sql/01-instalacion-local.sql\n";
echo "Restauracion: sql/02-restaurar-local.sql\n";
