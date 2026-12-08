<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';
use App\Auth\Sesion;
use App\Http;
Sesion::cerrar();
Http::redirigir('/');
