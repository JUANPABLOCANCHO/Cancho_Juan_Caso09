<?php
declare(strict_types=1);

namespace App\Auth;

final class Permisos
{
    public static function puedeCrearCotizacion(array $actor): bool
    {
        return ($actor['rol'] ?? '') === 'ejecutivo';
    }

    public static function puedeCrearRevision(array $actor): bool
    {
        return ($actor['rol'] ?? '') === 'ejecutivo';
    }

    public static function puedeAceptar(array $actor, int $clienteId): bool
    {
        return ($actor['rol'] ?? '') === 'cliente'
            && (int) ($actor['cliente_id'] ?? 0) === $clienteId;
    }

    public static function puedeConsultar(array $actor, int $clienteId): bool
    {
        if (($actor['rol'] ?? '') === 'ejecutivo') {
            return true;
        }
        return ($actor['rol'] ?? '') === 'cliente'
            && (int) ($actor['cliente_id'] ?? 0) === $clienteId;
    }
}
