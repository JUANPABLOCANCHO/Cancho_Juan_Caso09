<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';
use App\Auth\Sesion;
use App\Http;
$actor = Sesion::actor();
$token = Sesion::token();
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="/styles.css"><title>Cotizaciones de imprenta</title></head><body><main class="wrap">
<section class="card top"><div><h1>Cotizaciones para una imprenta</h1><p>Caso 09 · versiones, permisos y transacciones</p></div><?php if($actor):?><a class="btn danger" href="/logout.php">Cerrar sesión</a><?php endif;?></section>
<?php if(!$actor):?>
<section class="card"><h2>Iniciar sesión</h2><form method="post" action="/login.php"><label>Usuario<select name="usuario"><option value="ejecutivo">ejecutivo</option><option value="cliente_demo">cliente_demo</option><option value="cliente_otro">cliente_otro</option></select></label><label>Contraseña<input type="password" name="clave" value="Aula23-demo" required></label><button>Ingresar</button></form><p><small>Clave de laboratorio: <span class="mono">Aula23-demo</span></small></p></section>
<?php else:?>
<section class="card"><h2>Sesión actual</h2><p><strong>Usuario:</strong> <?=Http::html($actor['usuario'])?> · <strong>Rol:</strong> <?=Http::html($actor['rol'])?> · <strong>Cliente:</strong> <?=Http::html((string)($actor['cliente_nombre']??'No aplica'))?></p><a class="btn secondary" href="/permisos.php">Enséñeme sus permisos</a></section>
<div class="grid">
<?php if($actor['rol']==='ejecutivo'):?>
<section class="card"><h2>Crear cotización</h2><form method="post" action="/crear.php"><input type="hidden" name="csrf" value="<?=Http::html($token)?>"><label>Código<input name="codigo" value="COT-025" required></label><label>Cliente ID<input name="cliente_id" type="number" value="1" min="1" required></label><label>Tiraje<input name="tiraje" type="number" value="50" min="1" required></label><label>Ancho mm<input name="ancho" type="number" step="0.01" value="210" required></label><label>Alto mm<input name="alto" type="number" step="0.01" value="297" required></label><label>Concepto 1<input name="concepto1" value="Impresion full color" required></label><label>Cantidad 1<input name="cantidad1" type="number" step="0.01" value="50" required></label><label>Precio 1<input name="precio1" type="number" step="0.01" value="2.00" required></label><button>Crear</button></form></section>
<section class="card"><h2>Crear revisión</h2><form method="post" action="/revision.php"><input type="hidden" name="csrf" value="<?=Http::html($token)?>"><label>Código<input name="codigo" value="COT-024" required></label><label>Tiraje<input name="tiraje" type="number" value="150" required></label><label>Ancho mm<input name="ancho" type="number" step="0.01" value="210" required></label><label>Alto mm<input name="alto" type="number" step="0.01" value="297" required></label><label>Concepto 1<input name="concepto1" value="Impresion full color" required></label><label>Cantidad 1<input name="cantidad1" type="number" step="0.01" value="150" required></label><label>Precio 1<input name="precio1" type="number" step="0.01" value="1.60" required></label><button>Emitir revisión</button></form></section>
<?php endif;?>
<section class="card"><h2>Consultar versiones</h2><form method="get" action="/versiones.php"><label>Código<input name="codigo" value="COT-024" required></label><button>Consultar</button></form></section>
<?php if($actor['rol']==='cliente'):?>
<section class="card"><h2>Aceptar versión</h2><form method="post" action="/aceptar.php"><input type="hidden" name="csrf" value="<?=Http::html($token)?>"><label>Código<input name="codigo" value="COT-024" required></label><label>ID de versión<input name="version_id" type="number" value="2" min="1" required></label><button>Aceptar última versión</button></form><p><small>Solo puede aceptar la última versión vigente de una cotización propia.</small></p></section>
<?php endif;?>
</div>
<?php endif;?>
</main></body></html>
