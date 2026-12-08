<?php
declare(strict_types=1);

namespace App\Domain;

use DomainException;

final class ReglasCotizacion
{
    public static function validarCodigo(string $codigo): void
    {
        if (!preg_match('/\ACOT-[0-9]{3,6}\z/', $codigo)) {
            throw new DomainException('El codigo debe tener formato COT-024.');
        }
    }

    public static function validarTiraje(int $tiraje): void
    {
        if ($tiraje < 25) {
            throw new DomainException('El tiraje minimo es 25.');
        }
    }

    public static function validarMedidas(float $ancho, float $alto): void
    {
        if ($ancho <= 0 || $alto <= 0) {
            throw new DomainException('Las medidas deben ser mayores que cero.');
        }
    }

    public static function validarPartidas(array $partidas): void
    {
        if ($partidas === []) {
            throw new DomainException('Debe ingresar al menos una partida.');
        }
        foreach ($partidas as $p) {
            $concepto = trim((string) ($p['concepto'] ?? ''));
            $cantidad = (float) ($p['cantidad'] ?? 0);
            $precio = (float) ($p['precio_unitario'] ?? -1);
            if ($concepto === '' || $cantidad <= 0 || $precio < 0) {
                throw new DomainException('Revise concepto, cantidad y precio de las partidas.');
            }
        }
    }
}
