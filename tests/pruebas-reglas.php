<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

use App\Domain\ReglasCotizacion;

function prueba(string $nombre, callable $fn, bool $debeFallar=false): bool {
    try { $fn(); $ok=!$debeFallar; }
    catch (DomainException) { $ok=$debeFallar; }
    echo ($ok?'[OK]   ':'[FALLO]') . $nombre . PHP_EOL;
    return $ok;
}

$ok=[];
$ok[]=prueba('Tiraje 25 permitido', fn()=>ReglasCotizacion::validarTiraje(25));
$ok[]=prueba('Tiraje 24 rechazado', fn()=>ReglasCotizacion::validarTiraje(24), true);
$ok[]=prueba('Codigo COT-024 valido', fn()=>ReglasCotizacion::validarCodigo('COT-024'));
$ok[]=prueba('Codigo incorrecto rechazado', fn()=>ReglasCotizacion::validarCodigo('24'), true);
$ok[]=prueba('Medidas positivas permitidas', fn()=>ReglasCotizacion::validarMedidas(210,297));
$ok[]=prueba('Medida cero rechazada', fn()=>ReglasCotizacion::validarMedidas(0,297), true);
$ok[]=prueba('Partida valida', fn()=>ReglasCotizacion::validarPartidas([['concepto'=>'Impresion','cantidad'=>50,'precio_unitario'=>2]]));
$ok[]=prueba('Partida vacia rechazada', fn()=>ReglasCotizacion::validarPartidas([]), true);
exit(in_array(false,$ok,true)?1:0);
