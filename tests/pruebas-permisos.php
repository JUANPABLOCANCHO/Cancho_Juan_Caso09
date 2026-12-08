<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

use App\Auth\Permisos;

$ejecutivo = ['usuario'=>'ejecutivo','rol'=>'ejecutivo','cliente_id'=>null];
$cliente1 = ['usuario'=>'cliente_demo','rol'=>'cliente','cliente_id'=>1];
$cliente2 = ['usuario'=>'cliente_otro','rol'=>'cliente','cliente_id'=>2];

$casos = [
    ['Ejecutivo crea cotizacion', Permisos::puedeCrearCotizacion($ejecutivo) === true],
    ['Cliente no crea cotizacion', Permisos::puedeCrearCotizacion($cliente1) === false],
    ['Ejecutivo crea revision', Permisos::puedeCrearRevision($ejecutivo) === true],
    ['Cliente propio puede aceptar', Permisos::puedeAceptar($cliente1, 1) === true],
    ['Cliente ajeno no puede aceptar', Permisos::puedeAceptar($cliente2, 1) === false],
    ['Ejecutivo consulta cualquier cliente', Permisos::puedeConsultar($ejecutivo, 2) === true],
    ['Cliente consulta recurso propio', Permisos::puedeConsultar($cliente1, 1) === true],
    ['Cliente no consulta recurso ajeno', Permisos::puedeConsultar($cliente1, 2) === false],
];

$fallos=0;
foreach($casos as [$nombre,$ok]){
    echo ($ok?'[OK]   ':'[FALLO]') . $nombre . PHP_EOL;
    if(!$ok) $fallos++;
}
exit($fallos===0?0:1);
