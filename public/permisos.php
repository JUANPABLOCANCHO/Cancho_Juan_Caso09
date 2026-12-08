<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';
use App\Auth\Permisos;
use App\Auth\Sesion;
use App\Http;
$actor = Sesion::actor();
if ($actor === null) Http::redirigir('/');
$si = static fn(bool $v) => $v ? 'Sí' : 'No';
$clienteId = (int)($actor['cliente_id'] ?? 0);
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="/styles.css"><title>Permisos</title></head><body><main class="wrap"><section class="card">
<h1>Permisos de la cuenta</h1>
<p><strong>Usuario:</strong> <?=Http::html($actor['usuario'])?></p>
<p><strong>Rol:</strong> <?=Http::html($actor['rol'])?></p>
<p><strong>Cliente asociado:</strong> <?=Http::html((string)($actor['cliente_nombre'] ?? 'No aplica'))?></p>
<table><tr><th>Acción</th><th>Permiso</th><th>Alcance</th></tr>
<tr><td>Crear cotización</td><td><?=$si(Permisos::puedeCrearCotizacion($actor))?></td><td>Ejecutivo</td></tr>
<tr><td>Crear revisión</td><td><?=$si(Permisos::puedeCrearRevision($actor))?></td><td>Ejecutivo</td></tr>
<tr><td>Consultar cotización</td><td>Sí</td><td>Ejecutivo: todas / Cliente: solo propias</td></tr>
<tr><td>Aceptar versión</td><td><?=$actor['rol']==='cliente'?'Sí':'No'?></td><td>Solo la última versión vigente de su propia cotización</td></tr>
</table>
<p class="ok"><strong>Para explicar al profesor:</strong> el rol define qué acción puede hacer; el recurso define sobre qué cotización puede hacerla.</p>
<a class="btn" href="/">Volver</a>
</section></main></body></html>
