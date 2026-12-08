<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';
use App\Auth\Sesion; use App\Database\Conexion; use App\Http; use App\Repository\CotizacionRepositorio; use App\Service\CotizacionServicio;
$actor=Sesion::actor(); if($actor===null) Http::redirigir('/'); if($_SERVER['REQUEST_METHOD']!=='POST') Http::responder(405,'Método no permitido.'); if(!Sesion::tokenValido($_POST['csrf']??null)) Http::responder(403,'Token de sesión inválido.');
$codigo=strtoupper(Http::texto($_POST['codigo']??null)); $clienteId=(int)($_POST['cliente_id']??0); $tiraje=(int)($_POST['tiraje']??0); $ancho=(float)($_POST['ancho']??0); $alto=(float)($_POST['alto']??0); $partidas=[['concepto'=>Http::texto($_POST['concepto1']??null),'cantidad'=>(float)($_POST['cantidad1']??0),'precio_unitario'=>(float)($_POST['precio1']??-1)]];
try{$pdo=Conexion::crear();$s=new CotizacionServicio($pdo,new CotizacionRepositorio($pdo));$estado=$s->crearCotizacion($actor,$codigo,$clienteId,$tiraje,$ancho,$alto,$partidas);}catch(DomainException $e){Http::responder(422,$e->getMessage());}
match($estado){201=>Http::responder(201,'Cotización y versión 1 creadas en una transacción.'),403=>Http::responder(403,'Tu rol no permite crear cotizaciones.'),404=>Http::responder(404,'Cliente no encontrado.'),409=>Http::responder(409,'Código de cotización duplicado. Se conserva el original.'),default=>Http::responder(500,'Resultado inesperado.')};
