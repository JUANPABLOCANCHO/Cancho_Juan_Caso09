<?php
declare(strict_types=1);

namespace App;

final class Http
{
    public static function html(string $v): string
    {
        return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function texto(mixed $v): string
    {
        return is_string($v) ? trim($v) : '';
    }

    public static function redirigir(string $ruta = '/'): never
    {
        header('Location: ' . $ruta, true, 303);
        exit;
    }

    public static function responder(int $codigo, string $mensaje): never
    {
        http_response_code($codigo);
        header('Content-Type: text/html; charset=UTF-8');
        $m = self::html($mensaje);
        echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
        echo '<link rel="stylesheet" href="/styles.css"><title>Resultado</title></head><body><main class="wrap"><section class="card">';
        echo "<h1>HTTP {$codigo}</h1><p>{$m}</p><a class=\"btn\" href=\"/\">Volver</a>";
        echo '</section></main></body></html>';
        exit;
    }
}
