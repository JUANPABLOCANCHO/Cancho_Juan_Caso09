<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Auth\Sesion;
use App\Http;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Http::redirigir('/');
}
$usuario = Http::texto($_POST['usuario'] ?? null);
$clave = Http::texto($_POST['clave'] ?? null);
if (!Sesion::autenticar($usuario, $clave)) {
    Http::responder(401, 'Usuario o contraseña incorrectos.');
}
Http::redirigir('/');
