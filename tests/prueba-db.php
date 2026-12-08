<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

use App\Database\Conexion;
use App\Repository\CotizacionRepositorio;

try {
    $repo = new CotizacionRepositorio(Conexion::crear());
    $cot = $repo->buscarCotizacionPorCodigo('COT-024');
    if ($cot === false) {
        throw new RuntimeException('No existe COT-024.');
    }
    $versiones = $repo->listarVersiones((int)$cot['id']);
    $ok = count($versiones) === 2
        && (int)$versiones[0]['tiraje'] === 50
        && (int)$versiones[1]['tiraje'] === 100
        && $versiones[0]['estado'] === 'Reemplazada'
        && $versiones[1]['estado'] === 'Vigente';
    echo $ok ? "[OK] COT-024 tiene v1=50 Reemplazada y v2=100 Vigente.\n" : "[FALLO] Datos iniciales distintos.\n";
    exit($ok?0:1);
} catch (Throwable $e) {
    fwrite(STDERR, '[FALLO] ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
