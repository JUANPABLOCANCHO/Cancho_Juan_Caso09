<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';
use App\Auth\Sesion; use App\Database\Conexion; use App\Http; use App\Repository\CotizacionRepositorio; use App\Service\CotizacionServicio;
$actor=Sesion::actor(); if($actor===null) Http::redirigir('/'); if($_SERVER['REQUEST_METHOD']!=='POST') Http::responder(405,'Método no permitido.'); if(!Sesion::tokenValido($_POST['csrf']??null)) Http::responder(403,'Token de sesión inválido.');
$codigo=strtoupper(Http::texto($_POST['codigo']??null)); $versionId=(int)($_POST['version_id']??0); if($versionId<1) Http::responder(422,'Versión inválida.');
$pdo=Conexion::crear();$s=new CotizacionServicio($pdo,new CotizacionRepositorio($pdo));$estado=$s->aceptar($actor,$codigo,$versionId);
match($estado){200=>Http::responder(200,'Última versión aceptada. La cotización queda cerrada.'),403=>Http::responder(403,'No puedes aceptar una cotización de otro cliente.'),404=>Http::responder(404,'Cotización no encontrada.'),409=>Http::responder(409,'Solo se acepta la última versión vigente y una sola vez.'),default=>Http::responder(500,'Resultado inesperado.')};
